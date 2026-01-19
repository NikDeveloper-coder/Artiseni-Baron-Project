<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Package Report</title>
  <style>
    /* PDF-safe modern styling (Tailwind/DaisyUI inspired) */
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 12px;
      color: #111827; /* gray-900 */
      margin: 0;
      padding: 24px;
      background: #ffffff;
    }

    .container {
      width: 100%;
    }

    .card {
      border: 1px solid #e5e7eb; /* gray-200 */
      border-radius: 12px;
      padding: 18px 18px 14px 18px;
      background: #ffffff;
    }

    .header {
      text-align: left;
      margin-bottom: 12px;
    }

    .title {
      font-size: 18px;
      font-weight: 800;
      margin: 0;
      line-height: 1.2;
    }

    .subtitle {
      margin: 6px 0 0 0;
      color: #6b7280; /* gray-500 */
      font-size: 11px;
    }

    .meta-row {
      margin-top: 10px;
      padding-top: 10px;
      border-top: 1px solid #e5e7eb;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      border: 1px solid #e5e7eb;
      background: #f9fafb; /* gray-50 */
      color: #111827;
    }

    .badge-success {
      border-color: #bbf7d0; /* green-200 */
      background: #ecfdf5;   /* green-50 */
      color: #065f46;        /* green-800 */
    }

    .badge-warning {
      border-color: #fde68a; /* amber-200 */
      background: #fffbeb;   /* amber-50 */
      color: #92400e;        /* amber-800 */
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin-top: 14px;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      overflow: hidden;
    }

    thead th {
      background: #f9fafb; /* gray-50 */
      color: #374151;      /* gray-700 */
      font-weight: 800;
      text-align: left;
      padding: 10px 10px;
      border-bottom: 1px solid #e5e7eb;
      font-size: 11px;
      white-space: nowrap;
    }

    tbody td {
      padding: 10px 10px;
      border-bottom: 1px solid #e5e7eb;
      vertical-align: top;
    }

    tbody tr:last-child td {
      border-bottom: 0;
    }

    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .muted { color: #6b7280; }
    .strong { font-weight: 800; }

    .total-row td {
      background: #f9fafb;
      font-weight: 900;
    }

    .amount {
      font-variant-numeric: tabular-nums;
      white-space: nowrap;
    }

    .pill {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 8px;
      font-size: 11px;
      border: 1px solid #e5e7eb;
      background: #ffffff;
      color: #111827;
      white-space: nowrap;
    }

    .pill-gray {
      background: #f9fafb;
      color: #374151;
    }

    .pill-red {
      background: #fef2f2;
      border-color: #fecaca;
      color: #991b1b;
    }

    .footer {
      margin-top: 10px;
      font-size: 10px;
      color: #6b7280;
      text-align: left;
    }
  </style>
</head>
<body>
  <?php
    $totalBookings = 0;
    $totalEarnings = 0;
    $totalCommission = 0;

    // If you want a single global date range, you can set these from controller:
    // $reportStart = $reportStart ?? null;
    // $reportEnd   = $reportEnd ?? null;
  ?>

  <div class="container">
    <div class="card">
      <div class="header">
        <h2 class="title">Package Earnings Report</h2>
        <p class="subtitle">Summary of bookings, earnings, and commission per package.</p>

        <div class="meta-row">
          <span class="badge">Currency: RM</span>
          <span class="badge badge-warning">Commission: 10%</span>
          <span class="badge badge-success">Generated: <?= date('Y-m-d H:i') ?></span>
        </div>
      </div>

      <table>
        <thead>
          <tr>
            <th style="width: 9%;">ID</th>
            <th>Package</th>
            <th class="text-center" style="width: 14%;">Bookings</th>
            <th class="text-right" style="width: 16%;">Earnings (RM)</th>
            <th class="text-right" style="width: 16%;">Commission</th>
            <th style="width: 22%;">Date Range</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($packages as $p): ?>
            <?php
              $commission = $p['earnings'] * 0.1;
              $totalBookings += $p['total_bookings'];
              $totalEarnings += $p['earnings'];
              $totalCommission += $commission;
            ?>
            <tr>
              <td class="muted"><?= $p['package_id'] ?></td>

              <td>
                <div class="strong"><?= esc($p['package_name']) ?></div>
                <?php if (!empty($p['package_description'])): ?>
                  <div class="muted" style="font-size: 11px; margin-top: 2px;">
                    <?= esc($p['package_description']) ?>
                  </div>
                <?php endif; ?>
              </td>

              <td class="text-center">
                <span class="pill pill-gray"><?= (int)$p['total_bookings'] ?></span>
              </td>

              <td class="text-right amount strong">
                <?= number_format($p['earnings'], 2) ?>
              </td>

              <td class="text-right amount">
                <span class="pill pill-red"><?= number_format($commission, 2) ?></span>
              </td>

              <td>
                <span class="pill"><?= $p['start_date'] ?></span>
                <span class="muted">→</span>
                <span class="pill"><?= $p['end_date'] ?></span>
              </td>
            </tr>
          <?php endforeach; ?>

          <tr class="total-row">
            <td colspan="2" class="strong">TOTAL</td>
            <td class="text-center"><span class="pill pill-gray"><?= $totalBookings ?></span></td>
            <td class="text-right amount strong"><?= number_format($totalEarnings, 2) ?></td>
            <td class="text-right amount strong"><?= number_format($totalCommission, 2) ?></td>
            <td class="muted">—</td>
          </tr>
        </tbody>
      </table>

      <div class="footer">
        Note: Commission is calculated as 10% of earnings. Amounts are formatted to 2 decimal places.
      </div>
    </div>
  </div>
</body>
</html>
