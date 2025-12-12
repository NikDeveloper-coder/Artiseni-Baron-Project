<?php namespace App\Controllers;

use App\Models\PhysicalBookingTokenModel;
use CodeIgniter\Controller;
use CodeIgniter\I18n\Time;

class PhysicalBooking extends Controller
{
    protected $tokenModel;

    public function __construct()
    {
        $this->tokenModel = new PhysicalBookingTokenModel();
    }

    // Generate token and show QR URL (for admin or setup)
public function generateToken()
{
    $token = bin2hex(random_bytes(16));
    $expiresAt = \CodeIgniter\I18n\Time::now()->addMinutes(30); // valid for 30 min

    $this->tokenModel->save([
        'token' => $token,
        'expires_at' => $expiresAt->toDateTimeString(),
        'used' => 0,
    ]);

    $qrUrl = base_url("physical-booking?token=$token");

    // Google Chart API for QR code image
    $qrCodeImg = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=" . urlencode($qrUrl);

    echo "<h2>Physical Booking QR Code</h2>";
    echo "<p>Scan this QR code physically to access the booking page.</p>";
    echo "<img src='$qrCodeImg' alt='QR Code' style='width:200px;height:200px;' />";
    echo "<p>Or open URL: <a href='$qrUrl'>$qrUrl</a></p>";
}


    // Show booking page only if valid token
    public function index()
    {
        $token = $this->request->getGet('token');

        if (!$token) {
            return redirect()->to('/unauthorized'); // Or show an error view
        }

        $tokenRecord = $this->tokenModel->where('token', $token)->first();

        if (!$tokenRecord) {
            return redirect()->to('/unauthorized');
        }

        if ($tokenRecord['used']) {
            return redirect()->to('/unauthorized');
        }

        $now = new \DateTime();
        $expiresAt = new \DateTime($tokenRecord['expires_at']);
        if ($now > $expiresAt) {
            // delete token on expire
            $this->tokenModel->delete($tokenRecord['id']);
            return redirect()->to('/unauthorized');
        }


        // Mark token as used (optional, if you want one-time use)
        $this->tokenModel->update($tokenRecord['id'], ['used' => 1]);

        // Show booking form (load your booking view here)
        return view('Discovery/package');
    }
}
