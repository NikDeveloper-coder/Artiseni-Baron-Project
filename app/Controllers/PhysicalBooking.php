<?php

namespace App\Controllers;

use App\Models\PhysicalBookingTokenModel;
use App\Models\PackageModel;
use App\Models\VendorModel;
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

        session()->setTempdata('booking_channel', 'physical', 600);

        // QR will point here
        return redirect()->to(base_url('/'));
    }

    // Physical booking page
    public function index($name_vendor)
    {
        $packageModel = new PackageModel();
        $vendorModel  = new VendorModel();

        $vendor = $vendorModel
            ->select('vendor_id')
            ->where('status', 'verified')
            ->where('vendor_name', $name_vendor)
            ->first();

        if (!$vendor) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Vendor not found');
        }

        $data['vendor'] = $vendor;

        $data['packages'] = $packageModel
            ->where('status', 'Approved')
            ->where('vendor_id', $vendor['vendor_id'])
            ->findAll();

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

            // Allow physical booking for 2 minutes
            session()->setTempdata('physical_booking_allowed', true, 120);

            // One-time token
            $this->tokenModel->delete($record['id']);

            // Redirect to homepage WITHOUT removing session
            return redirect()->to('/');
        }

        // STEP 2: Normal homepage load
        return view('physical_page/view', $data);
    }
}
