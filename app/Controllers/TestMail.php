<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use GuzzleHttp\Client;

class TestMail extends Controller
{
    public function index()
    {
        // ✅ Brevo API key from env file (safer than hardcoding)
        $apiKey = getenv('BREVO_API_KEY') ?: 'YOUR_API_KEY_HERE';

        // ✅ Create Brevo HTTP client
        $client = new Client([
            'base_uri' => 'https://api.brevo.com/v3/smtp/email',
            'headers' => [
                'accept'       => 'application/json',
                'api-key'      => $apiKey,
                'content-type' => 'application/json',
            ],
        ]);

        // ✅ Email payload
        $data = [
            'sender' => [
                'name'  => 'Mangroove Booking System',
                'email' => 'no-reply@mangroovedemo.store'
            ],
            'to' => [
                ['email' => 'nizamnik21@gmail.com', 'name' => 'Nizam']
            ],
            'subject' => '✅ Brevo API Test (SSL workaround)',
            'htmlContent' => '<h3>Hello!</h3><p>This is a test email via Brevo API.</p>'
        ];

        try {
            // 🔹 Send email with SSL verification disabled
            $response = $client->post('', [
                'json'   => $data,
                'verify' => false
            ]);

            echo "✅ Email sent successfully!<br>";
            echo "Status code: " . $response->getStatusCode() . "<br>";
            echo "Response: " . $response->getBody();
        } catch (\Exception $e) {
            echo "❌ Failed to send email:<br>";
            echo $e->getMessage();
        }
    }
}
