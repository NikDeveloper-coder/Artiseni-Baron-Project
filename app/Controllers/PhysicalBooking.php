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

        return redirect()->to($qrUrl);
    }


    // Show booking page only if valid token
    public function index()
    {
        $token = $this->request->getGet('token');

        // STEP 1: First access via QR
        if ($token) {

            $tokenRecord = $this->tokenModel
                ->where('token', $token)
                ->first();

            if (!$tokenRecord) {
                return redirect()->to('/unauthorized');
            }

            if (Time::now()->isAfter($tokenRecord['expires_at'])) {
                $this->tokenModel->delete($tokenRecord['id']);
                return redirect()->to('/unauthorized');
            }

            // ✅ Store session flag
            session()->set('physical_booking_allowed', true);

            // ✅ Delete token immediately
            $this->tokenModel->delete($tokenRecord['id']);

            // ✅ Redirect to clean URL (NO TOKEN)
            return redirect()->to('/physical-booking');
        }

        // STEP 2: Clean URL access
        if (!session()->get('physical_booking_allowed')) {
            return redirect()->to('/unauthorized');
        }

        return view('physical_page/view');
    }
}
