<?php

namespace App\Controllers;

use App\Models\BookingModels;
use CodeIgniter\API\ResponseTrait;
use Config\BillPlz;
use App\Services\EmailService;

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

        $bookingModel = new BookingModels();

        $total  = (float) ($json['total'] ?? 0);
        $amount = (int) round($total * 100);

        $bookingId = $bookingModel->insert([
            'name'       => $json['name'] ?? null,
            'email'      => $json['email'] ?? null,
            'phone'      => $json['phone'] ?? null,
            'location'   => $json['location'] ?? null,
            'package'    => $json['package'] ?? null,
            'date'       => $json['date'] ?? null,
            'time'       => $json['time'] ?? null,
            'adults'     => (int) ($json['adults'] ?? 0),
            'children'   => (int) ($json['children'] ?? 0),
            'total'      => $total,
            'status'     => 'pending',
            'email_sent' => 0,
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
            $consoleLogs = "<script>console.log('Booking not yet paid or emails already sent.');</script>";
        }

        return view('notification/thank_you', [
            'booking' => $booking,
            'bill'    => $bill ?? [],

        ]);
    }
}
