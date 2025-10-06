<?php

namespace App\Controllers;
use CodeIgniter\Controller;

class MailTest extends Controller
{
    public function index()
    {
        $email = \Config\Services::email();

        $email->setTo('nizamnik21@gmail.com'); // Dummy email, will appear in Papercut
        $email->setFrom('noreply@mangroovedemo.store', 'Mangrove Demo');
        $email->setSubject('Papercut SMTP Test');
        $email->setMessage('<h2>Hello!</h2><p>This is a test email via Papercut SMTP.</p>');

        if ($email->send()) {
            return "✅ Email sent successfully. Check Papercut inbox.";
        } else {
            return "❌ Failed to send email.<br>" . $email->printDebugger(['headers']);
        }
    }
}
