<?php

namespace App\Controllers;

use App\Models\VendorModel;
use App\Models\PackageModel;
use App\Models\BookingModel;

class AdminController extends BaseController
{
    // Dashboard
    public function dashboard()
    {
        $vendorModel = new VendorModel();
        $packageModel = new PackageModel();
        $bookingModel = new BookingModel();

        // GET parameters
        $filter = $this->request->getGet('filter');     // all | month | custom
        $start_date = $this->request->getGet('start_date'); // custom filter
        $end_date = $this->request->getGet('end_date');   // custom filter
        $sortCol = $this->request->getGet('sortCol') ?? 'earnings'; // sort by earnings/bookings
        $sortDir = $this->request->getGet('sortDir') ?? 'asc';      // asc/desc

        // Earnings + Booking count query
        $builder = $bookingModel
            ->select('
        bookings.package_id,
        packages.package_name,
        COUNT(bookings.booking_id) as total_bookings,
        SUM(bookings.number_of_people * packages.price_per_person) as earnings,
        MIN(DATE(bookings.created_at)) as start_date,
        MAX(DATE(bookings.created_at)) as end_date
    ')
            ->join('packages', 'packages.package_id = bookings.package_id')
            ->groupBy('bookings.package_id, packages.package_name');


        // Filters
        if ($filter === 'month') {
            $builder->where('MONTH(bookings.created_at)', date('m'))
                ->where('YEAR(bookings.created_at)', date('Y'));
        } elseif ($filter === 'custom' && $start_date && $end_date) {
            $builder->where('DATE(bookings.created_at) >=', $start_date)
                ->where('DATE(bookings.created_at) <=', $end_date);
        }

        // Sorting
        if (in_array($sortCol, ['earnings', 'total_bookings']) && in_array($sortDir, ['asc', 'desc'])) {
            $builder->orderBy($sortCol, strtoupper($sortDir));
        }

        $earningsData = $builder->findAll();

        // Dashboard counters
        $data = [
            'totalVendors' => $vendorModel->countAllResults(),
            'totalPackages' => $packageModel->countAllResults(),
            'totalBookings' => $bookingModel->countAllResults(),
            'packages' => $earningsData,
            'filter' => $filter,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'sortCol' => $sortCol,
            'sortDir' => $sortDir,
            'title' => 'Dashboard'
        ];

        return view('admin/dashboard_home', $data);
    }

    // Vendors page
    public function vendors()
    {
        $vendorModel = new VendorModel();
        $data['vendors'] = $vendorModel->orderBy('created_at', 'DESC')->findAll();
        $data['title'] = 'Manage Vendors';
        return view('admin/manage_vendors', $data);
    }

    // Packages page
    public function packages()
    {
        $packageModel = new PackageModel();
        $data['packages'] = $packageModel->orderBy('created_at', 'DESC')->findAll();
        $data['title'] = 'Manage Packages';
        return view('admin/manage_packages', $data);
    }

    // Approve vendor
    public function approveVendor($id)
    {
        $vendorModel = new VendorModel();
        $vendor = $vendorModel->find($id);

        if (!$vendor) {
            return redirect()->back()->with('error', 'Vendor not found.');
        }

        $vendor['status'] = 'verified';
        $vendor['updated_at'] = date('Y-m-d H:i:s');
        $vendorModel->save($vendor);

        return redirect()->back()->with('success', 'Vendor approved.');
    }

    // Reject vendor
    public function rejectVendor($id)
    {
        $vendorModel = new VendorModel();
        $vendor = $vendorModel->find($id);

        if (!$vendor) {
            return redirect()->back()->with('error', 'Vendor not found.');
        }

        $vendor['status'] = 'rejected';
        $vendor['updated_at'] = date('Y-m-d H:i:s');
        $vendorModel->save($vendor);

        return redirect()->back()->with('success', 'Vendor rejected.');
    }

    // Approve package
    public function approvePackage($id)
    {
        $packageModel = new PackageModel();
        $package = $packageModel->find($id);

        if (!$package) {
            return redirect()->back()->with('error', 'Package not found.');
        }

        $package['status'] = 'approved';
        $package['updated_at'] = date('Y-m-d H:i:s');
        $packageModel->save($package);

        return redirect()->back()->with('success', 'Package approved.');
    }

    // Reject package
    public function rejectPackage($id)
    {
        $packageModel = new PackageModel();
        $package = $packageModel->find($id);

        if (!$package) {
            return redirect()->back()->with('error', 'Package not found.');
        }

        $package['status'] = 'rejected';
        $package['updated_at'] = date('Y-m-d H:i:s');
        $packageModel->save($package);

        return redirect()->back()->with('success', 'Package rejected.');
    }
}
