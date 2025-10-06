<?php

namespace App\Controllers;

use App\Models\VendorModel;
use App\Models\PackageModel;
use App\Models\BookingModel;

class VendorController extends BaseController
{
    protected $vendorModel;
    protected $packageModel;
    protected $bookingModel;

    public function __construct()
    {
        $this->vendorModel = new VendorModel();
        $this->packageModel = new PackageModel();
        $this->bookingModel = new BookingModel();
    }

    // ==========================
    // MAIN DASHBOARD
    // ==========================
    public function dashboard()
    {
        $vendorId = session()->get('vendor_id');
        if (!$vendorId) {
            return redirect()->to('/vendor/login')->with('error', 'Please login first.');
        }

        $vendor = $this->vendorModel->find($vendorId);
        $packages = $this->packageModel->where('vendor_id', $vendorId)->findAll();
        $bookings = $this->bookingModel
            ->select('bookings.*, packages.package_name')
            ->join('packages', 'packages.package_id = bookings.package_id')
            ->where('packages.vendor_id', $vendorId)
            ->findAll();

        return view('vendor/dashboard', [
            'vendor' => $vendor,
            'packages' => $packages,
            'bookings' => $bookings
        ]);
    }

    // ==========================
    // MY PACKAGES PAGE
    // ==========================
    public function packages()
    {
        $vendorId = session()->get('vendor_id');
        if (!$vendorId) {
            return redirect()->to('/vendor/login')->with('error', 'Please login first.');
        }

        $packages = $this->packageModel->where('vendor_id', $vendorId)->findAll();

        return view('vendor/packages', ['packages' => $packages]);
    }

    // ==========================
    // BOOKINGS PAGE
    // ==========================
    public function bookings()
    {
        $vendorId = session()->get('vendor_id');
        if (!$vendorId) {
            return redirect()->to('/vendor/login')->with('error', 'Please login first.');
        }

        $bookings = $this->bookingModel
            ->select('bookings.*, packages.package_name, packages.price_per_person, (bookings.number_of_people * packages.price_per_person) as total_price')
            ->join('packages', 'packages.package_id = bookings.package_id')
            ->where('packages.vendor_id', $vendorId)
            ->findAll();


        return view('vendor/bookings', ['bookings' => $bookings]);
    }

    // ==========================
    // PROFILE PAGE
    // ==========================
    public function profile()
    {
        $vendorId = session()->get('vendor_id');
        if (!$vendorId) {
            return redirect()->to('/vendor/login')->with('error', 'Please login first.');
        }

        $vendor = $this->vendorModel->find($vendorId);

        return view('vendor/profile', ['vendor' => $vendor]);
    }

    // ==========================
    // ADD PACKAGE
    // ==========================
    public function create()
    {
        $vendorId = session()->get('vendor_id');
        if (!$vendorId) {
            return redirect()->to('/vendor/login')->with('error', 'Please login first.');
        }

        $vendor = $this->vendorModel->find($vendorId);
        $packages = $this->packageModel->where('vendor_id', $vendorId)->findAll();
        $bookings = $this->bookingModel
            ->select('bookings.*, packages.package_name')
            ->join('packages', 'packages.package_id = bookings.package_id')
            ->where('packages.vendor_id', $vendorId)
            ->findAll();

        return view('vendor/dashboard', [
            'vendor' => $vendor,
            'packages' => $packages,
            'bookings' => $bookings
        ]);
    }

    public function store()
    {
        $vendorId = session()->get('vendor_id');
        if (!$vendorId) {
            return redirect()->to('/vendor/login')->with('error', 'Please login first.');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'package_name' => 'required',
            'package_description' => 'required',
            'price_per_person' => 'required|numeric',
            'image_url' => 'uploaded[image_url]|max_size[image_url,2048]|is_image[image_url]',
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $packageImage = $this->request->getFile('image_url');
        if ($packageImage && $packageImage->isValid()) {
            $packageImageName = $packageImage->getRandomName();
            $packageImage->move(FCPATH . 'uploads/packages/', $packageImageName);
        } else {
            $packageImageName = null;
        }

        $this->packageModel->insert([
            'vendor_id' => $vendorId,
            'package_name' => $this->request->getPost('package_name'),
            'description' => $this->request->getPost('package_description'),
            'price_per_person' => $this->request->getPost('price_per_person'),
            'image_url' => $packageImageName,
            'status' => 'pending_approval',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/vendor/packages')->with('success', 'Package submitted successfully!');
    }
}
