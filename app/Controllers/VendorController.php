<?php

namespace App\Controllers;

use App\Models\VendorModel;
use App\Models\PackageModel;
use App\Models\BookingModels;

class VendorController extends BaseController
{
    // Dashboard
    public function dashboard()
    {
        $vendorModel = new VendorModel();
        $packageModel = new PackageModel();
        $bookingModel = new \App\Models\BookingModels();

        $filter = $this->request->getGet('filter');
        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');
        $sortCol = $this->request->getGet('sortCol') ?? 'created_at';
        $sortDir = $this->request->getGet('sortDir') ?? 'desc';

        // ✅ Show each booking individually instead of totals
        $builder = $bookingModel
            ->select('id, name, package, total, DATE(created_at) as date, status')
            ->orderBy($sortCol, $sortDir);

        if ($filter === 'month') {
            $builder->where('MONTH(created_at)', date('m'))
                ->where('YEAR(created_at)', date('Y'));
        } elseif ($filter === 'custom' && $start_date && $end_date) {
            $builder->where('DATE(created_at) >=', $start_date)
                ->where('DATE(created_at) <=', $end_date);
        }

        $bookings = $builder->findAll();

        $data = [
            'totalVendors' => $vendorModel->countAllResults(),
            'totalPackages' => $packageModel->countAllResults(),
            'totalBookings' => $bookingModel->countAllResults(),
            'bookings' => $bookings,
            'filter' => $filter,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'sortCol' => $sortCol,
            'sortDir' => $sortDir,
            'title' => 'Dashboard'
        ];

        return view('vendor/dashboard', $data);
    }

    // Vendors page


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


}
