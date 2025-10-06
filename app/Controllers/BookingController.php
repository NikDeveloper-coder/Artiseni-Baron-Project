<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PackageModel;
use App\Models\VendorModel;
use App\Models\CustomerModel;

class BookingController extends BaseController
{
    protected $bookingModel;
    protected $packageModel;
    protected $vendorModel;
    protected $customerModel;

    public function __construct()
    {
        $this->bookingModel   = new BookingModel();
        $this->packageModel   = new PackageModel();
        $this->vendorModel    = new VendorModel();
        $this->customerModel  = new CustomerModel();
    }

    // Handle booking form submission
    public function store($packageId)
    {
        // Ensure package exists
        $package = $this->packageModel->find($packageId);
        if (!$package) {
            return redirect()->to('/discovery')->with('error', 'Package not found.');
        }

        // Assume logged-in customer
        $customerId = session()->get('user_id'); 
        if (!$customerId) {
            return redirect()->to('/login')->with('error', 'Please login to book.');
        }

        // Collect form data
        $bookingDate    = $this->request->getPost('booking_date');
        $timeSlot       = $this->request->getPost('time_slot');
        $numberOfPeople = (int) $this->request->getPost('number_of_people');

        // Insert booking
        $this->bookingModel->insert([
            'package_id'       => $packageId,
            'customer_id'      => $customerId,
            'booking_date'     => $bookingDate,
            'time_slot'        => $timeSlot,
            'number_of_people' => $numberOfPeople,
            'status'           => 'pending',
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s')
        ]);

        // Retrieve latest booking with customer + vendor details
        $booking = $this->bookingModel
            ->select('bookings.*, customers.full_name, customers.email as customer_email, vendors.vendor_name, vendors.email as vendor_email')
            ->join('customers', 'customers.customer_id = bookings.customer_id')
            ->join('packages', 'packages.package_id = bookings.package_id')
            ->join('vendors', 'vendors.vendor_id = packages.vendor_id')
            ->where('bookings.package_id', $packageId)
            ->where('bookings.customer_id', $customerId)
            ->orderBy('bookings.created_at', 'DESC')
            ->first();

        // Show confirmation transcript page
        return view('Discovery/comfirmation', [
            'booking' => $booking,
            'package' => $package
        ]);
    }
}
