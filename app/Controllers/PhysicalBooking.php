<?php namespace App\Controllers;

use App\Models\PhysicalBookingTokenModel;
use App\Models\PackageModel;
use CodeIgniter\Controller;
use CodeIgniter\I18n\Time;

class PhysicalBooking extends Controller
{
    protected $tokenModel;

    public function __construct()
    {
        $this->tokenModel = new PhysicalBookingTokenModel();
    }

    // ADMIN ONLY — generate QR token
    public function generateToken()
    {
        $secret = $this->request->getGet('key');

        // ✅ Validate secret key
        if ($secret !== env('PHYSICAL_QR_SECRET')) {
            return view('errors/error');
        }

        $token = bin2hex(random_bytes(16));

        $this->tokenModel->insert([
            'token'      => $token,
            'expires_at' => Time::now()->addMinutes(30),
        ]);

        // QR will point here
        return redirect()->to(
            base_url('physical-booking?token=' . $token)
        );
    }

    // Physical booking page
    public function index()
    {

        $packageModel = new PackageModel();
        $data['packages'] = $packageModel->where('status', 'Approved')->findAll();
        $token = $this->request->getGet('token');

        // STEP 1: Access via QR
        if ($token) {
            $record = $this->tokenModel
                ->where('token', $token)
                ->first();

            if (!$record || Time::now()->isAfter($record['expires_at'])) {
                if ($record) {
                    $this->tokenModel->delete($record['id']);
                }
                return view('errors/error');
            }

            session()->setTempdata('physical_booking_allowed', true, 60);

            // One-time token → delete
            $this->tokenModel->delete($record['id']);

            // Hide token from URL
            return redirect()->to('/physical-booking');
        }

        // STEP 2: Clean URL access
        if (!session()->get('physical_booking_allowed')) {
            return view('errors/error');
        }

        return view('physical_page/view', $data);
    }
}
