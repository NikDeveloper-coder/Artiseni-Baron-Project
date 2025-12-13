<?php
namespace App\Controllers;

class Payment extends BaseController
{
    public function create()
    {
        // 🔑 Replace with your own Sandbox keys
        $api_key = "2b92a4d9-0d6a-488e-a6db-5260d3cf6ad2";        // e.g. sandbox_xxxxxx
        $collection_id = "4we4qy9t";  // e.g. abcd1234

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://www.billplz-sandbox.com/api/v3/bills");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        // Skip SSL checks (development only)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);


        // Sample data for test
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'collection_id' => $collection_id,
            'email' => 'testuser@email.com',
            'mobile' => '0123456789',
            'name' => 'Test User',
            'amount' => 1000, // in cents (RM10.00)
            'callback_url' => base_url('payment/callback'),
            'description' => 'Basic Test Order #1'
        ]));

        // API authentication
        curl_setopt($ch, CURLOPT_USERPWD, $api_key . ":");

        $result = curl_exec($ch);

        if ($result === false) {
            // ❌ cURL failed (network or SSL issue)
            echo "cURL Error: " . curl_error($ch);
        } else {
            // ✅ Show raw API response
            echo "<pre>Raw API Response:\n";
            print_r($result);
            echo "</pre>";

            // Try decoding JSON
            $response = json_decode($result, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                echo "<pre>Decoded JSON:\n";
                print_r($response);
                echo "</pre>";

                // Redirect if bill created
                if (isset($response['url'])) {
                    echo "<a href='" . $response['url'] . "' target='_blank'>👉 Pay Now (Sandbox)</a>";
                }
            } else {
                echo "<p>⚠️ Failed to decode JSON.</p>";
            }
        }

        curl_close($ch);
    }

    public function callback()
    {
        // Billplz sends callback after payment
        $bill_id = $this->request->getPost('id');
        $paid = $this->request->getPost('paid');

        echo "<pre>Callback Data:\n";
        print_r($this->request->getPost());
        echo "</pre>";

        if ($paid === "true") {
            echo "✅ Payment Success for Bill ID: $bill_id";
        } else {
            echo "❌ Payment Failed for Bill ID: $bill_id";
        }
    }
}
