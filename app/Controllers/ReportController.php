<?php

namespace App\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\BookingModel;

class ReportController extends BaseController
{
    public function packageReport()
    {
        $bookingModel = new BookingModel();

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

        $data['packages'] = $builder->findAll();

        // Load view as HTML
        $html = view('admin/report_pdf', $data);

        // Setup Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape'); // portrait or landscape
        $dompdf->render();

        // Output as download
        $dompdf->stream("package_report.pdf", ["Attachment" => false]);
    }
}
