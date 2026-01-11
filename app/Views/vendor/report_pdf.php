<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Package Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Package Earnings Report</h2>

    <table>
        <thead>
            <tr>
                <th>Package ID</th>
                <th>Package Name</th>
                <th>Total Bookings</th>
                <th>Earnings (RM)</th>
                <th>Commission (10%)</th>
                <th>Date Range</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $totalBookings = 0;
                $totalEarnings = 0;
                $totalCommission = 0;
            ?>
            <?php foreach ($packages as $p): ?>
                <?php 
                    $commission = $p['earnings'] * 0.1;
                    $totalBookings += $p['total_bookings'];
                    $totalEarnings += $p['earnings'];
                    $totalCommission += $commission;
                ?>
                <tr>
                    <td><?= $p['package_id'] ?></td>
                    <td><?= esc($p['package_name']) ?></td>
                    <td><?= $p['total_bookings'] ?></td>
                    <td><?= number_format($p['earnings'], 2) ?></td>
                    <td><?= number_format($commission, 2) ?></td>
                    <td><?= $p['start_date'] ?> → <?= $p['end_date'] ?></td>
                </tr>
            <?php endforeach; ?>

            <tr style="font-weight:bold;background:#f2f2f2;">
                <td colspan="2">TOTAL</td>
                <td><?= $totalBookings ?></td>
                <td><?= number_format($totalEarnings, 2) ?></td>
                <td><?= number_format($totalCommission, 2) ?></td>
                <td>—</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
