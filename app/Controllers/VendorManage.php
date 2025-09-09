<?php

namespace App\Controllers;

use App\Models\VendorModel;
use App\Models\PackageModel;
use App\Models\BookingModel;

class VendorManage extends BaseController
{
    public function index()
    {
        $vendorModel = new VendorModel();
        $packageModel = new PackageModel();
        $bookingModel = new BookingModel();

        // Pick the first vendor (for now, no login)
        $vendor = $vendorModel->first();

        if (!$vendor) {
            return "No vendor found in database.";
        }

        // Get packages of this vendor
        $packages = $packageModel->where('vendor_id', $vendor['vendor_id'])->findAll();

        // Get bookings for vendor's packages
        $bookings = [];
        if ($packages) {
            $packageIds = array_column($packages, 'package_id');
            $bookings = $bookingModel->whereIn('package_id', $packageIds)->findAll();
        }

        $data = [
            'vendor' => $vendor,
            'packages' => $packages,
            'bookings' => $bookings
        ];

        return view('vendor', $data);
    }
}
