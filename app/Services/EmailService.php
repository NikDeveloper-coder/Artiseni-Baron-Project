<?php

namespace App\Services;

use GuzzleHttp\Client;
use Config\Services; 

class EmailService
{
    protected string $apiKey;
    protected Client $client;
    protected string $adminEmail;
    protected string $fromEmail;
    protected string $fromName;


    public function __construct()
    {
        $this->apiKey = env('BREVO_API_KEY');
        $this->adminEmail = env('ADMIN_EMAIL', 'nizamnik22@gmail.com');
        $this->fromEmail = env('FROM_EMAIL', 'no-reply@mangroovedemo.store');
        $this->fromName = env('FROM_NAME', 'De Baron Holiday');

        $this->client = new Client([
            'base_uri' => 'https://api.brevo.com/v3/',
            'headers'  => [
                'accept'       => 'application/json',
                'api-key'      => $this->apiKey, 
                'content-type' => 'application/json',
            ],

            'verify' => false, // <-- disable SSL verification for development

        ]);
    }

    public function sendCustomerEmail(array $booking)
    {
        $subject = "Booking Confirmation – {$booking['package']} on {$booking['date']}";
        
        $html = "
            <p>Dear {$booking['name']},</p>

            <p>Thank you for booking your Langkawi adventure with <b>De Baron Holiday</b>, proudly operated under <i>Baron Group of Hotels</i>.</p>

            <p>We’re excited to confirm your booking details:</p>

            <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Booking ID:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['id']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Package:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['package']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Date:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['date']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Time Slot:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['time']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Number of Pax:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['adults']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Number of Pax:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['children']}</td></tr>

                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Total Amount:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>RM {$booking['total']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Payment Status:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>{$booking['status']}</b></td></tr>
            </table>
            
            <p><b>Guest Information:</b><br>
                Name: {$booking['name']}<br>
                Email: {$booking['email']}<br>
                Phone: {$booking['phone']}</p>

            <p><b>Important Notes:</b><br>
                • Please arrive at least 15 minutes before your time slot.<br>
                • Bring along your booking confirmation or Booking ID for verification.<br>
                • Activities are subject to weather conditions.<br>
                • For any enquiries, please contact us at baronhotelapp@gmail.com
            <p>We look forward to seeing you soon!<br>
                Warm regards,<br>
                <i>De Baron Holiday Team</i><br>
                Baron Group of Hotels</p>
        ";

        return $this->send($booking['email'], $booking['name'], $subject, $html);
    }

    public function sendAdminEmail(array $booking)
    {
        $subject = "New Booking Received – {$booking['package']} on {$booking['date']}";
        
        $fromName = 'De Baron Booking Engine';
        
        // Assuming 'e()' is an available helper function for escaping
        $remarks = !empty($booking['remarks']) ? nl2br(e($booking['remarks'])) : 'None';
        
        $html = "
            <p>Dear De Baron Holiday Team,</p>

            <p>A new booking has been made through your Outdoor Activities Booking Engine.</p>

            <p>Please find the booking details below:</p>

            <table style='width: 100%; border-collapse: collapse;'>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee; width: 40%;'><b>Booking ID:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['id']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Name:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['name']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Email:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['email']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Phone Number:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['phone']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Date of Trip:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['date']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Package Type:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['package']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Time Slot:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['time']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Number of Pax:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['adults']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Number of Pax:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>{$booking['children']}</td></tr>

                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Total Amount:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'>RM {$booking['total']}</td></tr>
                <tr><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>Payment Status:</b></td><td style='padding: 5px; border-bottom: 1px solid #eee;'><b>{$booking['status']}</b></td></tr>            </table>
            
            <p>Please ensure all arrangements are made accordingly.</p>

            <p>Thank you,<br>
                De Baron Holiday<br>
                (Under Baron Group of Hotels)</p>
        ";

        return $this->send($this->adminEmail, 'De Baron Team', $subject, $html, $fromName);
    }

    private function send($toEmail, $toName, $subject, $htmlContent, $fromName = null, $fromEmail = null)
    {
        $finalFromName = $fromName ?? $this->fromName;
        $finalFromEmail = $fromEmail ?? $this->fromEmail;

        $data = [
            'sender' => ['name' => $finalFromName, 'email' => $finalFromEmail],
            'to'     => [['email' => $toEmail, 'name' => $toName]],
            'subject'=> $subject,
            'htmlContent' => $htmlContent,
        ];

        try {
            $response = $this->client->post('smtp/email', ['json' => $data]);
            
            $body = (string) $response->getBody();
            log_message('info', "Email sent to {$toEmail} | Status: {$response->getStatusCode()} | Response: {$body}");
            
            return [
                'status' => 'sent',
                'http_code' => $response->getStatusCode(),
                'body' => json_decode($body, true),
            ];
        } catch (\Exception $e) {
            $requestData = json_encode($data);
            log_message('error', "Email failed to {$toEmail}: " . $e->getMessage() . "\nRequest Data: " . $requestData);
            
            return [
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }
    }
}