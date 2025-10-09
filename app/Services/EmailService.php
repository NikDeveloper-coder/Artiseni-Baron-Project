<?php

namespace App\Services;

use GuzzleHttp\Client;
use Config\Services;

class EmailService
{
    protected $apiKey;
    protected $client;

    public function __construct()
    {
        $this->apiKey = env('BREVO_API_KEY');
        $this->client = new Client([
            'base_uri' => 'https://api.brevo.com/v3/smtp/email',
            'headers'  => [
                'accept'       => 'application/json',
                'api-key'      => $this->apiKey,
                'content-type' => 'application/json',
            ],
        ]);
    }

    public function sendCustomerEmail(array $booking)
    {
        $subject = '✅ Payment Received - Your Mangrove Tour Booking';
        $html = "
            <h3>Hi {$booking['name']},</h3>
            <p>We’ve received your payment for <b>packages {$booking['package']}</b>.</p>
            <p><b>Date:</b> {$booking['date']}<br>
               <b>Time:</b> {$booking['time']}<br>
               <b>Adult:</b> {$booking['adults']}<br>
               <b>Children:</b> {$booking['children']}<br>
               <b>Total:</b> RM {$booking['total']}</p>
            <p>Thank you for booking with us! 🌿<br>
               <b>Mangroove Adventures Team</b></p>
        ";
        return $this->send($booking['email'], $booking['name'], $subject, $html);
    }

    public function sendAdminEmail(array $booking)
    {
        $subject = '🧾 New Paid Booking - ' . $booking['name'];
        $html = "
            <h3>New Booking Paid</h3>
            <p><b>Name:</b> {$booking['name']}<br>
               <b>Email:</b> {$booking['email']}<br>
               <b>Phone:</b> {$booking['phone']}<br>
               <b>Package:</b> {$booking['package']}<br>
               <b>Adult:</b> {$booking['adults']}<br>
               <b>Children:</b> {$booking['children']}<br>
               <b>Date:</b> {$booking['date']}<br>
               <b>Time:</b> {$booking['time']}<br>
               <b>Total:</b> RM {$booking['total']}<br>
               <b>Status:</b> Paid ✅</p>
        ";
        return $this->send('admin@mangroove.com', 'Admin', $subject, $html, 'Mangrove System');
    }

    private function send($toEmail, $toName, $subject, $htmlContent, $fromName = 'Mangrove Booking', $fromEmail = 'no-reply@mangroovedemo.store')
    {
        $data = [
            'sender' => ['name' => $fromName, 'email' => $fromEmail],
            'to'     => [['email' => $toEmail, 'name' => $toName]],
            'subject'=> $subject,
            'htmlContent' => $htmlContent,
        ];

        try {
            $response = $this->client->post('', ['json' => $data, 'verify' => false]);
            $body = (string) $response->getBody();
            log_message('info', "Email sent to {$toEmail} | Status: {$response->getStatusCode()} | Response: {$body}");
            return [
                'status' => 'sent',
                'http_code' => $response->getStatusCode(),
                'body' => json_decode($body, true),
            ];
        } catch (\Exception $e) {
            log_message('error', "Email failed to {$toEmail}: " . $e->getMessage());
            return [
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }
    }
}
