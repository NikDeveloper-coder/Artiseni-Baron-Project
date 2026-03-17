<?php

namespace App\Controllers;

use App\Models\VendorModel;
use App\Models\PackageModel;
use App\Models\BookingModels;

class AdminController extends BaseController
{
    public function __construct()
    {
        if (! session()->get('isAdminLoggedIn')) {
            redirect()->to('admin/login')->send();
            exit;
        }

        if (session()->get('isAdminLoggedIn')) {
            return view('admin/admin_dashboard');
            exit;
        }
    }

    // Dashboard
    public function dashboard()
    {
        $vendorModel = new VendorModel();
        $packageModel = new PackageModel();
        $bookingModel = new BookingModels();
        $list_package = [];

        $filter = $this->request->getGet('filter');
        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');
        $sortCol = $this->request->getGet('sortCol') ?? 'created_at';
        $sortDir = $this->request->getGet('sortDir') ?? 'desc';
        $filter_package = $this->request->getGet('filter_package');
        

        if($filter_package == 'all' || $filter_package == null){
            $builder = $bookingModel
            ->select('id, name, package, total, DATE(created_at) as date, status')
            ->orderBy($sortCol, $sortDir);
        } else {
            $builder = $bookingModel
            ->select('id, name, package, total, DATE(created_at) as date, status')
            ->orderBy($sortCol, $sortDir)
            ->where('package', $filter_package);        }

        if ($filter === 'month') {
            $builder->where('MONTH(created_at)', date('m'))
                ->where('YEAR(created_at)', date('Y'));
        } elseif ($filter === 'custom' && $start_date && $end_date) {
            $builder->where('DATE(created_at) >=', $start_date)
                ->where('DATE(created_at) <=', $end_date);
                        }

        $bookings = $builder->paginate(10);

        $query = $packageModel->where('status','Approved')->get();

        // Get unique package names
        foreach ($query->getResult() as $row) {
            $list_package[] = $row->package_name;
        }

        $totalEarnings = $bookingModel->selectSum('total')->where('status', 'paid')->first()['total'] ?? 0;
        
        $totalEarningsValue = $bookingModel->selectSum('total')->where('status', 'paid')->first()['total'] ?? 0;

        $totalCommission = $totalEarningsValue * 0.10; // Assuming 10% commission
        

        $totalPackages = $packageModel->where('status','Approved')->countAllResults();


        $data = [
            'totalPackages' => $totalPackages,
            'totalBookings' => $bookingModel->countAllResults(),
            'totalEarnings' => $bookingModel->selectSum('total')->where('status', 'paid')->first()['total'] ?? 0,
            'totalCommission' => $totalCommission,
            'bookings' => $bookings,
            'pager' => $bookingModel->pager,
            'list_package' => $list_package,
            'filter' => $filter,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'sortCol' => $sortCol,
            'sortDir' => $sortDir,
            'title' => 'Dashboard'
        ];

        return view('admin/dashboard_home', $data);
    }

    // ===========================
    // 🛎️ Booking Management Feature
    // ===========================

    public function approve_package($id)
    {
        $packageModel = new PackageModel();
        $packageModel->update($id, ['status' => 'Approved']);

        session()->setFlashdata('success', 'Package approved successfully.');

        return redirect()->back();
    }

        public function get_product()
    {
        $packageModel = new PackageModel();
        $package = $packageModel->find();

        if (!$package) {
            return redirect()->back()->with('error', 'Package not found.');
        }

        $data = [
            'packages' => $package
        ];

        return view('admin/manage_packages', $data);
    }

    public function reject_package($id)
    {
        $packageModel = new PackageModel();
        $packageModel->update($id, ['status' => 'Rejected']);

        session()->setFlashdata('reject', 'Package rejected successfully.');

        return redirect()->back();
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

        return view('admin/calendar_view', $data);
    }

    public function calendars()
    {
        $data['title'] = 'Booking Calendar';
        return view('admin/calendar_view', $data);
    }

    public function carousel()
    {
        return view('admin/content/carousel_editor');
    }

    public function vendor_register_view()
    {
        return view('admin/vendor_manage/register_vendor');
    }

    public function vendor_register(){

        $vendorModel = new VendorModel();

        $email = $this->request->getPost('email');

        $existingVendor = $vendorModel
            ->where('email', $email)
            ->first();
        
        $existingName = $vendorModel
            ->where('vendor_name', $this->request->getPost('name'))
            ->first();

        if ($existingVendor) {
            session()->setFlashdata('error', 'Email has been registered');
            return redirect()->back()->withInput();
            if ($existingName) {
                session()->setFlashdata('error', 'Vendor name has been registered');
                return redirect()->back()->withInput();
            }else{

            }
        } else {

            $vendorModel->insert([
                'vendor_name' => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'phone_number' => $this->request->getPost('phone'),
                'status' => 'verified'

            ]);
        }
        return redirect()->to('/admin/vendor_register')->with('success', 'Vendor registered successfully.');
    } 
    
    public function vendor_card(){
        return view('admin/vendor_manage/profile');
    }

    public function vendor_card_edit(){
        $vendorModel = new VendorModel();

        
    }
    
    public function vendor_manage(){
        $vendorModel = new VendorModel();
        $data['vendors'] = $vendorModel->findAll();
        return view('admin/vendor_manage/manage_vendor', $data);
    }

}
