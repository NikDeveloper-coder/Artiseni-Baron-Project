<?php

namespace App\Controllers;

use App\Models\BookingModels;

class PublicCalendarController extends BaseController
{
    public function index()
    {
        $data['title'] = 'Vendor Booking Calendar';
        return view('public/calendar_view', $data);
    }

    public function bookings()
    {
        $bookingModel = new BookingModels();

        // Define your 4 main packages
        $mainPackages = [
            '6 Hour Sharing Boat Basis for Mangrove Tour',
            '5 Hour Sharing Boat Basis for Langkawi Mangrove Night Safari',
            '4 Hour Private Chartered Boat for Mangrove Tour + Swim',
            '4 Hour Private Chartered Boat for Mangrove Tour + Snorkeling'
        ];

        // Define colors for each package group
        $packageColors = [
            '6 Hour Sharing Boat Basis for Mangrove Tour' => '#3b82f6', // blue
            '5 Hour Sharing Boat Basis for Langkawi Mangrove Night Safari' => '#22c55e', // green
            '4 Hour Private Chartered Boat for Mangrove Tour + Swim' => '#facc15', // yellow
            '4 Hour Private Chartered Boat for Mangrove Tour + Snorkeling' => '#8b5cf6', // purple
        ];

        // Fetch all bookings
        $bookings = $bookingModel
            ->select('id, name, package, date, phone, email')
            ->findAll();

        // Group bookings by date and package
        $grouped = [];

        foreach ($bookings as $b) {
            $date = substr($b['date'], 0, 10); // Get date only (YYYY-MM-DD)
            $package = in_array($b['package'], $mainPackages) ? $b['package'] : 'Other';

            if (!isset($grouped[$date])) {
                $grouped[$date] = [];
            }
            if (!isset($grouped[$date][$package])) {
                $grouped[$date][$package] = [
                    'bookings' => [],
                ];
            }
            $grouped[$date][$package]['bookings'][] = $b;
        }

        $events = [];

        // Build FullCalendar event data per date-package group
        foreach ($grouped as $date => $packages) {
            foreach ($packages as $pkgName => $info) {
                $count = count($info['bookings']);
                $color = $packageColors[$pkgName] ?? '#3b82f6'; // fallback to blue

                $events[] = [
                    'id' => md5($date . $pkgName),  // unique ID
                    'title' => "{$pkgName} ({$count})",
                    'start' => $date,
                    'allDay' => true,
                    'extendedProps' => [
                        'bookings' => $info['bookings'],
                        'package' => $pkgName,
                        'date' => $date,
                    ],
                    'backgroundColor' => $color,
                    'borderColor' => $color,
                ];
            }
        }

        return $this->response->setJSON($events);
    }

    public function summary()
    {
        $bookingModel = new BookingModels();

        $total = $bookingModel->countAllResults();
        $paid = (new BookingModels())->where('status', 'paid')->countAllResults();
        $pending = (new BookingModels())->where('status', 'pending')->countAllResults();
        $cancelled = (new BookingModels())->where('status', 'cancelled')->countAllResults();

        return $this->response->setJSON(compact('total', 'paid', 'pending', 'cancelled'));
    }
}
