<?php

namespace App\Controllers;

use App\Models\VendorModel;
use App\Models\PackageModel;
use App\Models\BookingModels;

class VendorController extends BaseController
{

    public function __construct()
    {
        if (! session()->get('isLoggedIn')) {
            redirect()->to('vendor/login')->send();
            exit;
        }

        if (session()->get('isLoggedIn')) {
            return view('vendor/vendor_dashboard');
            exit;
        }
    }

    // Dashboard
    public function dashboard()
    {
        $vendorModel = new VendorModel();
        $packageModel = new PackageModel();
        $bookingModel = new \App\Models\BookingModels();
        $list_package = [];

        $filter = $this->request->getGet('filter');
        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');
        $sortCol = $this->request->getGet('sortCol') ?? 'created_at';
        $sortDir = $this->request->getGet('sortDir') ?? 'desc';
        $filter_package = $this->request->getGet('filter_package');


        if ($filter_package == 'all' || $filter_package == null) {
            $builder = $bookingModel
                ->select('id, name, package, total, DATE(created_at) as date, status')
                ->orderBy($sortCol, $sortDir);
        } else {
            $builder = $bookingModel
                ->select('id, name, package, total, DATE(created_at) as date, status')
                ->orderBy($sortCol, $sortDir)
                ->where('package', $filter_package);
        }

        //  Show each booking individually 


        if ($filter === 'month') {
            $builder->where('MONTH(created_at)', date('m'))
                ->where('YEAR(created_at)', date('Y'));
        } elseif ($filter === 'custom' && $start_date && $end_date) {
            $builder->where('DATE(created_at) >=', $start_date)
                ->where('DATE(created_at) <=', $end_date);
        }

        $bookings = $builder->findAll();

        $query = $packageModel->get();


        // Get unique package names
        foreach ($query->getResult() as $row) {
            $list_package[] = $row->package_name;
        }

        $totalEarningsValue = $bookingModel->selectSum('total')->where('status', 'paid')->first()['total'] ?? 0;

        $totalCommission = $totalEarningsValue * 0.10; // Assuming 10% commission



        $data = [
            'totalPackages' => $packageModel->countAllResults(),
            'totalBookings' => $bookingModel->countAllResults(),
            'totalEarnings' => $bookingModel->selectSum('total')->where('status', 'paid')->first()['total'] ?? 0,
            'totalCommission' => $totalCommission,
            'bookings' => $bookings,
            'list_package' => $list_package,
            'filter' => $filter,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'sortCol' => $sortCol,
            'sortDir' => $sortDir,
            'title' => 'Dashboard'
        ];

        return view('vendor/dashboard_home', $data);
    }

    // Vendors page
    public function vendors()
    {
        $vendorModel = new VendorModel();
        $data['vendors'] = $vendorModel->orderBy('created_at', 'DESC')->findAll();
        $data['title'] = 'Manage Vendors';
        return view('vendor/manage_vendors', $data);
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

    // ===========================
    // 📅 Booking Calendar Feature
    // ===========================
    public function calendar()
    {
        $bookingModel = new \App\Models\BookingModels();

        $bookings = $bookingModel
            ->select('id, name, package, date, time, total, status')
            ->orderBy('date', 'ASC')
            ->findAll();

        $events = [];
        foreach ($bookings as $b) {
            $events[] = [
                'id' => $b['id'],
                'title' => "{$b['package']} ({$b['status']})",
                'start' => $b['date'],
                'description' => "Customer: {$b['name']} | Time: {$b['time']} | RM {$b['total']}",
                'color' => match (strtolower($b['status'])) {
                    'paid' => '#16a34a',
                    'pending' => '#facc15',
                    'cancelled' => '#ef4444',
                    default => '#3b82f6'
                }
            ];
        }

        $data = [
            'title' => 'Booking Calendar',
            'events' => json_encode($events)
        ];

        return view('vendor/calendar_view', $data);
    }

    public function calendars()
    {
        $data['title'] = 'Booking Calendar';
        return view('vendor/calendar_view', $data);
    }

    public function calendar_single()
    {
        $bookingModel = new \App\Models\BookingModels();

        $bookings = $bookingModel
            ->select('id, name, package, date, time, total, status')
            ->orderBy('date', 'ASC')
            ->findAll();

        $events = [];
        foreach ($bookings as $b) {
            $events[] = [
                'id' => $b['id'],
                'title' => "{$b['package']} ({$b['status']})",
                'start' => $b['date'],
                'description' => "Customer: {$b['name']} | Time: {$b['time']} | RM {$b['total']}",
                'color' => match (strtolower($b['status'])) {
                    'paid' => '#16a34a',
                    'pending' => '#facc15',
                    'cancelled' => '#ef4444',
                    default => '#3b82f6'
                }
            ];
        }

        $data = [
            'title' => 'Booking Calendar',
            'events' => json_encode($events)
        ];

        return view('calendar', $data);
    }

    public function calendars_single()
    {
        $data['title'] = 'Booking Calendar';
        return view('calendar', $data);
    }

    // Calendar data endpoint (returns JSON)
    public function calendarData()
    {
        $bookingModel = new \App\Models\BookingModels();

        // Make sure your table has a 'date' column
        $bookings = $bookingModel->select('id, name, package, date, status')->findAll();

        $events = [];
        foreach ($bookings as $b) {
            // Color based on status
            $color = '#3b82f6'; // default blue
            if (strtolower($b['status']) === 'confirmed') {
                $color = '#22c55e'; // green
            } elseif (strtolower($b['status']) === 'pending') {
                $color = '#facc15'; // yellow
            } elseif (strtolower($b['status']) === 'cancelled') {
                $color = '#ef4444'; // red
            }

            $events[] = [
                'id' => $b['id'],
                'title' => $b['package'] . ' - ' . $b['name'],
                'start' => $b['date'], // 🗓 must exist in DB
                'backgroundColor' => $color,
                'borderColor' => $color,
            ];
        }

        return $this->response->setJSON($events);
    }

    public function add_product()
    {

        return view('vendor/add_product');
    }

    public function save_product()
    {

        $packageModel = new PackageModel();

        $package_name   = $this->request->getPost('package_name');
        $price = $this->request->getPost('price');
        $itinerary      = $this->request->getPost('itinerary');
        $what_included  = $this->request->getPost('what_included');
        $locations      = $this->request->getPost('locations');

        // JSON CONVERTION FUNCTION
        $toJson = function ($text) {
            return json_encode(
                array_values(
                    array_filter(
                        array_map('trim', explode("\n", $text))
                    )
                )
            );
        };

        $data = [
            'package_name'  => $package_name,
            'price'         => $price,
            'itinerary'     => $toJson($itinerary),
            'what_included' => $toJson($what_included),
            'locations'     => $toJson($locations),
        ];

        $packageModel->insert($data);

        // PRG pattern (IMPORTANT)
        return redirect()->back()->with('success', 'Package added successfully');
    }

    public function manage_products()
    {
        $packageModel = new PackageModel();


        $builder = $packageModel
            ->select('package_name, price, itinerary, what_included, locations');

        $packages = $builder->findAll();

        $data = [
            'packages' => $packages
        ];

        return view('vendor/manage_product', $data);
    }
}
