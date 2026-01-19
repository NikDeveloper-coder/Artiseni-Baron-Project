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

        $bookings = $bookingModel
            ->select('bookingsv1.id, bookingsv1.name, bookingsv1.package, bookingsv1.total,bookingsv1.date, bookingsv1.phone, bookingsv1.email')
            ->join('packages', 'packages.package_name = bookingsv1.package', 'inner')
            ->where('packages.vendor_id', $vendorId = session()->get('vendor_id'))
            ->findAll();

        // helper: normalize package text (avoid mismatch because of spaces/newlines)
        $norm = function ($s) {
            $s = (string) $s;
            $s = trim($s);
            $s = preg_replace('/\s+/', ' ', $s); // collapse spaces/newlines
            return $s === '' ? 'Unknown Package' : $s;
        };

        // ✅ helper: stable DARK readable color from package name (prevents light colors)
        $colorFor = function (string $packageName) {
            $hash = crc32($packageName);
            $h = $hash % 360;   // hue 0-359
            $s = 65;            // saturation %
            $l = 45;            // lightness % (keep it darker)

            // HSL -> RGB
            $c = (1 - abs(2 * $l / 100 - 1)) * ($s / 100);
            $x = $c * (1 - abs(fmod($h / 60, 2) - 1));
            $m = $l / 100 - $c / 2;

            if ($h < 60)      [$r, $g, $b] = [$c, $x, 0];
            elseif ($h < 120) [$r, $g, $b] = [$x, $c, 0];
            elseif ($h < 180) [$r, $g, $b] = [0, $c, $x];
            elseif ($h < 240) [$r, $g, $b] = [0, $x, $c];
            elseif ($h < 300) [$r, $g, $b] = [$x, 0, $c];
            else              [$r, $g, $b] = [$c, 0, $x];

            $r = (int)(($r + $m) * 255);
            $g = (int)(($g + $m) * 255);
            $b = (int)(($b + $m) * 255);

            return sprintf("#%02x%02x%02x", $r, $g, $b);
        };

        // Group bookings by date + package
        $grouped = [];

        foreach ($bookings as $b) {
            $date = substr((string)$b['date'], 0, 10);
            $pkg  = $norm($b['package']);

            $b['package'] = $pkg;
            $grouped[$date][$pkg]['bookings'][] = $b;
        }

        $events = [];

        foreach ($grouped as $date => $packages) {
            foreach ($packages as $pkgName => $info) {
                $count = count($info['bookings']);
                $color = $colorFor($pkgName);

                $events[] = [
                    'id' => md5($date . $pkgName),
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
