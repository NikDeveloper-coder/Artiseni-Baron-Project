<?php

namespace App\Controllers;
use App\Models\PackageModel;

class Discovery extends BaseController
{
    public function index()
    {
        $packageModel = new PackageModel();
        $packages = $packageModel
            ->select('packages.*, vendors.vendor_name')
            ->join('vendors', 'vendors.vendor_id = packages.vendor_id')
            ->where('packages.status', 'approved')
            ->findAll();


        return view('discovery/discovery', ['packages' => $packages]);
    }

    public function details($id)
    {
        $packageModel = new PackageModel();

        $package = $packageModel
            ->select('packages.*, vendors.vendor_name, vendors.email as vendor_email')
            ->join('vendors', 'vendors.vendor_id = packages.vendor_id')
            ->find($id);

        if (!$package) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Package not found");
        }

        return view('discovery/package_details', ['package' => $package]);
    }
}
