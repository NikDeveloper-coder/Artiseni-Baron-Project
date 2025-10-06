<?php

namespace App\Controllers;

use App\Models\BookingModels;
use CodeIgniter\API\ResponseTrait;
use Config\Billplz;

class BookingControllerV1 extends BaseController
{
    use ResponseTrait;

    protected $billplz;

    public function __construct()
    {
        $this->billplz = new Billplz();
    }

    public function save()
    {
        $json = $this->request->getJSON(true);
        $bookingModel = new BookingModels();

        // Step 1: Insert booking
        $bookingId = $bookingModel->insert([
            'name' => $json['name'] ?? null,
            'email' => $json['email'] ?? null,
            'phone' => $json['phone'] ?? null,
            'package' => $json['package'] ?? null,
            'date' => $json['date'] ?? null,
            'time' => $json['time'] ?? null,
            'adults' => $json['adults'] ?? 0,
            'children' => $json['children'] ?? 0,
            'total' => $json['total'] ?? 0,
            'status' => 'pending'
        ], true);

        // Step 2: Use the single package config
        $apiKey = $this->billplz->collections['packageA']['api_key'];
        $collectionId = $this->billplz->collections['packageA']['collection_id'];

        // Step 3: Billplz URL
        $url = "https://www.billplz-sandbox.com/api/v3/bills";

        // Step 4: Create Billplz Bill
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $apiKey . ":");
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'collection_id' => $collectionId,
            'email' => $json['email'],
            'name' => $json['name'],
            'amount' => intval($json['total'] * 100), // RM → sen
            'callback_url' => base_url('booking/callback'),
            'redirect_url' => base_url('booking/thankyou/' . $bookingId),
            'description' => 'Mangrove Tour Booking'
        ]));

        $result = curl_exec($ch);

        // ✅ Catch curl errors
        if (curl_errno($ch)) {
            return $this->response->setJSON([
                'success' => false,
                'error' => curl_error($ch)
            ]);
        }

        curl_close($ch);

        $bill = json_decode($result, true);

        // ✅ Debug response if Billplz didn’t return an id
        if (empty($bill['id'])) {
            return $this->response->setJSON([
                'success' => false,
                'billplz_response' => $bill
            ]);
        }

        // Step 5: Save Billplz ID
        $bookingModel->update($bookingId, [
            'bill_id' => $bill['id'],
            'bill_url' => $bill['url']
        ]);

        return $this->response->setJSON([
            'success' => true,
            'redirect_url' => $bill['url']
        ]);
    }

    public function callback()
{
    $bookingModel = new \App\Models\BookingModels();

    $billId = $this->request->getPost('id');       // Billplz Bill ID
    $paid   = $this->request->getPost('paid');     // true/false
    $status = $paid === "true" ? "paid" : "failed";

    // Update DB
    $bookingModel->where('bill_id', $billId)
                 ->set(['status' => $status])
                 ->update();

    return $this->response->setStatusCode(200);
}


    // ✅ Thank You Page
    public function thankyou($bookingId)
    {
        $bookingModel = new \App\Models\BookingModels();
        $booking = $bookingModel->find($bookingId);

        if (!$booking) {
            return "Booking not found!";
        }

        // --- Billplz check bill status ---
        $apiKey = $this->billplz->collections['packageA']['api_key'];
        $billId = $booking['bill_id'];

        $url = "https://www.billplz-sandbox.com/api/v3/bills/{$billId}";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $apiKey . ":");
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // disable SSL verify for localhost dev
        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            return "Error: " . curl_error($ch);
        }
        curl_close($ch);

        $bill = json_decode($result, true);

        // Update booking status
        if (isset($bill['paid']) && $bill['paid'] == true) {
            $bookingModel->update($bookingId, ['status' => 'paid']);
            $booking['status'] = 'paid';
        } else {
            $bookingModel->update($bookingId, ['status' => 'failed']);
            $booking['status'] = 'failed';
        }

        // --- Load thank you view ---
        return view('Discovery/thankyou', ['booking' => $booking, 'bill' => $bill]);
    }

}
