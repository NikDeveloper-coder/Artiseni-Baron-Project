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
        $this->adminEmail = env('ADMIN_EMAIL', 'baronhotelapp@gmail.com');
        $this->fromEmail = env('FROM_EMAIL', 'mangroove307@gmail.com');
        $this->fromName = env('FROM_NAME', 'De Baron Holiday');

        $this->client = new Client([
            'base_uri' => 'https://api.brevo.com/v3/',
            'headers'  => [
                'accept'       => 'application/json',
                'api-key'      => $this->apiKey,
                'content-type' => 'application/json',
            ],
            'verify' => false, // Disable SSL for local dev
        ]);
    }

    // =====================
    // CUSTOMER RECEIPT EMAIL
    // =====================
    public function sendCustomerEmail(array $booking)
    {
        // Format readable date
        $formattedDate = date('j F Y', strtotime($booking['date']));

        $subject = "Booking Confirmation – {$booking['package']} on {$formattedDate}";

        $html = "
        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='font-family: Arial, sans-serif; background: #f9fafb; padding: 30px 0;'>
          <tr>
            <td align='center'>
              <table width='600' cellpadding='0' cellspacing='0' style='background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05);'>

                <!-- Header -->
                <tr>
                  <td style='background: linear-gradient(90deg, #3b82f6, #06b6d4); color: #fff; text-align: center; padding: 25px 20px;'>
                    <h2 style='margin: 0; font-size: 22px;'>Booking Confirmation</h2>
                    <p style='margin: 5px 0 0; font-size: 14px;'>Your Langkawi Adventure Awaits!</p>
                  </td>
                </tr>

                <!-- Body -->
                <tr>
                  <td style='padding: 30px 40px; color: #111827; font-size: 14px; line-height: 1.6;'>
                    <p>Dear <b>{$booking['name']}</b>,</p>
                    <p>Thank you for booking your Langkawi adventure with <b>De Baron Holiday</b>, proudly operated under <i>Baron Group of Hotels</i>.</p>

                    <p><b>Here are your booking details:</b></p>

                    <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse: collapse; font-size: 14px; margin-bottom: 20px;'>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Booking ID:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'><b>{$booking['id']}</b></td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Package:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['package']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Date:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$formattedDate}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Time Slot:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['time']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Adults:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['adults']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Children:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['children']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'><b>Total Amount:</b></td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right; color: #16a34a;'><b>RM {$booking['total']}</b></td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'><b>Payment Status:</b></td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right; text-transform: uppercase;'><b>{$booking['status']}</b></td></tr>
                    </table>

                    <p><b>Guest Information:</b><br>
                      Name: {$booking['name']}<br>
                      Email: {$booking['email']}<br>
                      Phone: {$booking['phone']}
                    </p>

                    <p style='margin-top: 20px;'><b>Important Notes:</b></p>
                    <ul style='padding-left: 20px; margin-top: 5px; color: #374151;'>
                      <li>Please arrive at least <b>15 minutes before</b> your time slot.</li>
                      <li>Bring along your booking confirmation or Booking ID for verification.</li>
                      <li>Activities are subject to weather conditions.</li>
                      <li>For enquiries, contact us at <a href='mailto:baronhotelapp@gmail.com' style='color:#3b82f6;'>baronhotelapp@gmail.com</a>.</li>
                    </ul>

                    <p style='margin-top: 30px;'>We look forward to seeing you soon!<br>
                    <b>Warm regards,</b><br>
                    <i>De Baron Holiday Team</i><br>
                    Baron Group of Hotels</p>
                  </td>
                </tr>

                <!-- Footer -->
                <tr>
                  <td style='background: #f3f4f6; text-align: center; padding: 15px; font-size: 12px; color: #6b7280;'>
                    © " . date('Y') . " De Baron Holiday | All rights reserved.
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
        ";

        return $this->send($booking['email'], $booking['name'], $subject, $html);
    }

    // =====================
    // ADMIN NOTIFICATION EMAIL
    // =====================
    public function sendAdminEmail(array $booking)
    {
        $formattedDate = date('j F Y', strtotime($booking['date']));
        $subject = "New Booking Received – {$booking['package']} on {$formattedDate}";
        $fromName = 'De Baron Booking Engine';
        $remarks = !empty($booking['remarks']) ? nl2br(($booking['remarks'])) : 'None';

        $html = "
        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='font-family: Arial, sans-serif; background: #f9fafb; padding: 30px 0;'>
          <tr>
            <td align='center'>
              <table width='600' cellpadding='0' cellspacing='0' style='background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05);'>

                <!-- Header -->
                <tr>
                  <td style='background: linear-gradient(90deg, #2563eb, #0891b2); color: #fff; text-align: center; padding: 25px 20px;'>
                    <h2 style='margin: 0; font-size: 22px;'>New Booking Notification</h2>
                    <p style='margin: 5px 0 0; font-size: 14px;'>A new booking has been made via De Baron Holiday</p>
                  </td>
                </tr>

                <!-- Body -->
                <tr>
                  <td style='padding: 30px 40px; color: #111827; font-size: 14px; line-height: 1.6;'>
                    <p>Dear Team,</p>
                    <p>A new booking has been received from the website.</p>

                    <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse: collapse; font-size: 14px;'>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Booking ID:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['id']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Name:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['name']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Email:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['email']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Phone:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['phone']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Date of Trip:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$formattedDate}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Package Type:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['package']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Time Slot:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['time']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Adults:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['adults']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Children:</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['children']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'>Place Of Stay :</td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right;'>{$booking['place_stay']}</td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'><b>Total Amount:</b></td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right; color: #16a34a;'><b>RM {$booking['total']}</b></td></tr>
                      <tr><td style='padding: 6px 0; border-bottom: 1px solid #eee;'><b>Payment Status:</b></td><td style='padding: 6px 0; border-bottom: 1px solid #eee; text-align: right; text-transform: uppercase;'><b>{$booking['status']}</b></td></tr>
                    </table>

                    <p style='margin-top: 15px;'><b>Remarks:</b><br>{$remarks}</p>

                    <p style='margin-top: 20px;'>Please ensure necessary arrangements are made accordingly.</p>
                    <p>Thank you,<br><i>De Baron Holiday Booking System</i></p>
                  </td>
                </tr>

                <!-- Footer -->
                <tr>
                  <td style='background: #f3f4f6; text-align: center; padding: 15px; font-size: 12px; color: #6b7280;'>
                    © " . date('Y') . " De Baron Holiday | Internal Notification
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
        ";

        return $this->send($this->adminEmail, 'De Baron Team', $subject, $html, $fromName);
    }

    // =====================
    // SEND METHOD (Reusable)
    // =====================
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
            log_message('error', "Email failed to {$toEmail}: " . $e->getMessage());
            return ['status' => 'failed', 'error' => $e->getMessage()];
        }
    }
}
