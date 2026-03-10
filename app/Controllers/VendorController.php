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
                ->select('bookingsv1.id, bookingsv1.name, bookingsv1.package, bookingsv1.total, DATE(bookingsv1.created_at) as date, bookingsv1.status')
                ->join('packages', 'packages.package_name = bookingsv1.package', 'inner')
                ->where('packages.vendor_id', $vendorId = session()->get('vendor_id'))
                ->orderBy($sortCol, $sortDir);
        } else {
            $builder = $bookingModel
                ->select('bookingsv1.id, bookingsv1.name, bookingsv1.package, bookingsv1.total, DATE(bookingsv1.created_at) as date, bookingsv1.status')
                ->join('packages', 'packages.package_name = bookingsv1.package', 'inner')
                ->where('packages.vendor_id', $vendorId = session()->get('vendor_id'))
                ->orderBy($sortCol, $sortDir)
                ->where('bookingsv1.package', $filter_package);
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

        $query = $packageModel->where('vendor_id', session()->get('vendor_id'))->where('status', 'Approved')->get();


        $totalBooking = $bookingModel
            ->join('packages', 'packages.package_name = bookingsv1.package', 'inner')
            ->where('packages.vendor_id', $vendorId = session()->get('vendor_id'))
            ->countAllResults();

        $totalEarning = $bookingModel
            ->selectSum('total')
            ->where('bookingsv1.status', 'paid')
            ->join('packages', 'packages.package_name = bookingsv1.package', 'inner')
            ->where('packages.vendor_id', $vendorId = session()->get('vendor_id'))
            ->first()['total'] ?? 0;



        // Get unique package names
        foreach ($query->getResult() as $row) {
            $list_package[] = $row->package_name;
        }
        $totalEarningsValue = (float) $totalEarning;
        $totalCommission = $totalEarningsValue * 0.10; // Assuming 10% commission



        $data = [
            'totalPackages' => $packageModel->where('vendor_id', session()->get('vendor_id'))->countAllResults(),
            'totalBookings' => $totalBooking,
            'totalEarnings' => $totalEarning,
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


    public function add_product()
    {

        return view('vendor/add_product');
    }

    public function save_product()
    {

        $packageModel = new PackageModel();

        $package_name   = $this->request->getPost('package_name');
        $package_description   = $this->request->getPost('package_description');
        $price = $this->request->getPost('price');
        $itinerary      = $this->request->getPost('itinerary');
        $what_included  = $this->request->getPost('what_included');
        $times          = $this->request->getPost('time');
        $locations      = $this->request->getPost('locations');
        $type_price     = $this->request->getPost('type_price') ? '1' : '0';

        $exists = $packageModel
            ->where('package_name', $package_name)
            ->first();

        if ($exists) {

            session()->setFlashdata('failed', 'Package already exists');
            return redirect()->back();
        }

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
            'package_description'  => $package_description,
            'price'         => $price,
            'type_price'    => $this->request->getPost('type_price') ? '1' : '0',
            'itinerary'     => $toJson($itinerary),
            'what_included' => $toJson($what_included),
            'locations'     => $toJson($locations),
            'time'          => json_encode($times),
            'vendor_id'     => session()->get('vendor_id'),
            'status'       => "Pending", // Pending approval
        ];

        $packageModel->insert($data);

        session()->setFlashdata('success', 'Package added successfully');

        // PRG pattern (IMPORTANT)
        return redirect()->back();
    }

    public function manage_products()
    {
        $packageModel = new PackageModel();
        $vendor_id = session()->get('vendor_id');


        $builder = $packageModel
            ->select('package_id,package_name,package_description, price, itinerary, what_included, locations, status')
            ->where('vendor_id', $vendor_id);

        $packages = $builder->findAll();

        $data = [
            'packages' => $packages
        ];

        return view('vendor/manage_product', $data);
    }

    public function delete_product($id)
    {
        $packageModel = new PackageModel();

        $package = $packageModel->find($id);

        if (!$package) {
            return redirect()->back()->with('error', 'Package not found.');
        }

        $packageModel->delete($id);

        return redirect()->back()->with('success', 'Package deleted successfully.');
    }

    public function get_product($id)
    {
        $packageModel = new PackageModel();
        $package = $packageModel->find($id);

        if (!$package) {
            return redirect()->back()->with('error', 'Package not found.');
        }

        $data = [
            'package' => $package
        ];

        return view('vendor/edit_product', $data);
    }

    public function update_product($id)
    {
        $packageModel = new PackageModel();

        $package = $packageModel->find($id);

        if (!$package) {
            return redirect()->back()->with('error', 'Package not found.');
        }

        $package_name   = $this->request->getPost('package_name');
        $package_description   = $this->request->getPost('package_description');
        $price = $this->request->getPost('price');
        $itinerary      = $this->request->getPost('itinerary');
        $what_included  = $this->request->getPost('what_included');
        $locations      = $this->request->getPost('locations');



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
            'package_description'  => $package_description,
            'price'         => $price,
            'itinerary'     => $toJson($itinerary),
            'what_included' => $toJson($what_included),
            'locations'     => $toJson($locations),
        ];

        $packageModel->update($id, $data);

        session()->setFlashdata('success', 'Package updated successfully');


        return redirect()->back();
    }

    function profile(){
        return view('vendor/profile');
    }
}
