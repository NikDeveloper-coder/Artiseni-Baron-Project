<?php

namespace App\Controllers;

use App\Models\BookingModels;
use CodeIgniter\API\ResponseTrait;
use Config\BillPlz;
use App\Services\EmailService;
use App\Services\DetectService;

class BookingControllerV1 extends BaseController
{
    use ResponseTrait;

    protected $billplz;
    protected $emailService;

    public function __construct()
    {
        $this->billplz = new BillPlz();
        $this->emailService = new EmailService();
    }

    // ✅ Create booking and generate Billplz link
    public function save()
    {
        // Accept JSON requests
        $json = $this->request->getJSON(true);

        if (empty($json)) {
            return $this->fail('Invalid booking data');
        }

        date_default_timezone_set('Asia/Kuala_Lumpur');

        $bookingDateStr = (string) ($json['date'] ?? '');
        if ($bookingDateStr === '') {
            return $this->respond([
                'success' => false,
                'message' => 'Please choose a tour date.',
            ]);
        }

        // Validate format YYYY-MM-DD strictly
        $bookingDate = \DateTime::createFromFormat('Y-m-d', $bookingDateStr);
        $formatErrors = \DateTime::getLastErrors();
        if (!$bookingDate || ($formatErrors['warning_count'] ?? 0) > 0 || ($formatErrors['error_count'] ?? 0) > 0) {
            return $this->respond([
                'success' => false,
                'message' => 'Invalid date format. Use YYYY-MM-DD.',
            ]);
        }

        // Normalize time to midnight (so comparisons are clean)
        $bookingDate->setTime(0, 0, 0);

        $now = new \DateTime('now', new \DateTimeZone('Asia/Kuala_Lumpur'));
        $today = (clone $now)->setTime(0, 0, 0);

        $cutoff = (clone $today)->setTime(20, 0, 0); // 8:00 PM today (Malaysia)
        $isAfterCutoff = $now >= $cutoff;

        // Min date logic
        $minDaysAhead = $isAfterCutoff ? 2 : 1;
        $minDate = (clone $today)->modify("+{$minDaysAhead} days");
        $maxDate = (clone $today)->modify("+90 days");

        // Block too early
        if ($bookingDate < $minDate) {
            $minStr = $minDate->format('Y-m-d');
            return $this->respond([
                'success' => false,
                'message' => $isAfterCutoff
                    ? "⏰ After 8PM Malaysia time. Earliest booking date is {$minStr}."
                    : "⚠️ Earliest booking date is {$minStr}.",
            ]);
        }

        // Block too far
        if ($bookingDate > $maxDate) {
            return $this->respond([
                'success' => false,
                'message' => '⚠️ Booking date is too far. Maximum is 90 days ahead.',
            ], 400);
        }

        $validation = \Config\Services::validation();

        $validation->setRules([
            'name'     => 'required|min_length[2]|max_length[80]|regex_match[/^[a-zA-Z0-9 .-][^<>=]{2,80}$/]',
            'email'    => 'required|valid_email|max_length[120]',
            'phone'    => 'required|min_length[9]|max_length[20]|regex_match[/^[^<>=]*$/]',
            'location' => 'permit_empty|max_length[120]|regex_match[/^[^<>=]*$/]',
        ]);

        if (!$validation->run($json)) {
            return $this->respond([
                'success' => false,
                'message'  => "Please fill in all required fields correctly.",
            ]);
        }

        //prevent spam by IP and Name

        $name = trim((string) ($json['name'] ?? ''));
        if ($name === '') {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success' => false,
                    'message' => 'Name is required.',
                ]);
        }

        $throttler = service('throttler');
        $ip = $this->request->getIPAddress();

        if (! $throttler->check('booking-save-' . $ip, 10, 60)) {
            return $this->response
                ->setStatusCode(429)
                ->setJSON([
                    'success' => false,
                    'message' => 'Too many requests. Please wait 1 minute and try again.',
                ]);
        }

        // 3) Duplicate lock by name (1 minute)
        $cache = cache();

        // Use hash so key is short and safe
        $dupKey = $json['name'];

        if ($cache->get($dupKey) !== null) {
            return $this->response
                ->setStatusCode(409)
                ->setJSON([
                    'success' => false,
                    'message' => 'Duplicate booking detected. Please wait 1 minute before trying again.',
                ]);
        }

        // lock it for 60s
        $cache->save($dupKey, 1, 60);

        $bookingModel = new BookingModels();

        $total  = (float) ($json['total'] ?? 0);
        $amount = (int) round($total * 100);

        $bookingId = $bookingModel->insert([
            'name'            => $data['name'] ?? null,
            'email'           => $data['email'] ?? null,
            'phone'           => $data['phone'] ?? null,
            'place_stay'      => $data['location'] ?? null,
            'package'         => $json['package'] ?? null,
            'date'            => $json['date'] ?? null,
            'time'            => $json['time'] ?? null,
            'adults'          => (int) ($json['adults'] ?? 0),
            'children'        => (int) ($json['children'] ?? 0),
            'total'           => $total,
            'status'          => 'pending',
            'email_sent'      => 0,
        ], true);

        if (!$bookingId) {
            return $this->fail('Failed to create booking record.');
        }

        // BILLPLZ
        $packageKey   = 'packageA';
        $apiKey       = $this->billplz->collections[$packageKey]['api_key'];
        $collectionId = $this->billplz->collections[$packageKey]['collection_id'];
        $url          = "https://www.billplz-sandbox.com/api/v3/bills";

        $payload = [
            'collection_id' => $collectionId,
            'email'         => $json['email'] ?? '',
            'name'          => $json['name'] ?? '',
            'amount'        => $amount,
            'callback_url'  => base_url('booking/callback'),
            'redirect_url'  => base_url('booking/thankyou/' . $bookingId),
            'description'   => 'Mangrove Tour Booking',
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD        => $apiKey . ":",
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($payload),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            $err = curl_error($ch);
            curl_close($ch);
            return $this->fail('Billplz Error: ' . $err);
        }
        curl_close($ch);

        $bill = json_decode($result, true);

        if (empty($bill['id'])) {
            return $this->respond([
                'success'  => false,
                'message'  => 'Failed to create Billplz bill.',
                'response' => $bill,
            ], 400);
        }

        $bookingModel->update($bookingId, [
            'bill_id'  => $bill['id'],
            'bill_url' => $bill['url'],
        ]);

        // ✅ IMPORTANT: send new CSRF token back (because regenerate=true)
        return $this->response
            ->setHeader('X-CSRF-TOKEN', csrf_hash())
            ->setJSON([
                'success'      => true,
                'redirect_url' => $bill['url'],
            ]);
    }

    // ✅ Billplz callback after payment
    public function callback()
    {
        $bookingModel = new BookingModels();
        $billId = $this->request->getPost('id');
        $paid   = $this->request->getPost('paid');
        $status = ($paid === "true") ? "paid" : "failed";

        if (!$billId) {
            log_message('error', 'Callback failed: missing bill ID.');
            return $this->fail('Invalid callback data.');
        }

        $booking = $bookingModel->where('bill_id', $billId)->first();
        if (!$booking) {
            log_message('error', 'Callback failed: booking not found for bill ID ' . $billId);
            return $this->fail('Booking not found.');
        }

        $bookingModel->where('bill_id', $billId)->set(['status' => $status])->update();
        log_message('info', "Booking ID {$booking['id']} status updated to {$status}");

        $responseLogs = [];

        if ($status === "paid" && empty($booking['email_sent'])) {

            // Send emails
            $customerEmailLog = $this->emailService->sendCustomerEmail($booking);
            $adminEmailLog    = $this->emailService->sendAdminEmail($booking);

            $responseLogs = [
                'customer' => $customerEmailLog,
                'admin'    => $adminEmailLog,
            ];

            $bookingModel->update($booking['id'], ['email_sent' => 1]);
        }


        return $this->respond([
            'success' => true,
            'booking_id' => $booking['id'],
            'status' => $status,
            'email_logs' => $responseLogs
        ]);
    }

    // ✅ Thank You Page
    public function thankyou($bookingId)
    {
        $bookingModel = new BookingModels();
        $booking = $bookingModel->find($bookingId);
        if (!$booking) return "Booking not found!";

        // Check Billplz API to update status
        $apiKey = $this->billplz->collections['packageA']['api_key'];
        $billId = $booking['bill_id'];
        $url    = "https://www.billplz-sandbox.com/api/v3/bills/{$billId}";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD        => $apiKey . ":",
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $result = curl_exec($ch);
        if (!curl_errno($ch)) {
            $bill = json_decode($result, true);
            $status = (isset($bill['paid']) && $bill['paid']) ? 'paid' : 'failed';
            $bookingModel->update($bookingId, ['status' => $status]);
            $booking['status'] = $status;
        }
        curl_close($ch);


        // ✅ Send emails only once if paid
        if ($booking['status'] === 'paid' && empty($booking['email_sent'])) {
            $customerEmailLog = $this->emailService->sendCustomerEmail($booking);
            $adminEmailLog    = $this->emailService->sendAdminEmail($booking);
            $bookingModel->update($bookingId, ['email_sent' => 1]);
        } else {
            log_message('info', "Booking ID {$bookingId} already processed with status {$booking['status']} and email_sent={$booking['email_sent']}");
        }

        return view('notification/thank_you', [
            'booking' => $booking
        ]);
    }
}
