<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QR Code Generator</title>
  <link href="https://cdn.tailwindcss.com" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" type="text/css" />

</head>

<body class="bg-base-200 min-h-screen">

  <div class="max-w-3xl mx-auto py-10 px-4">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold">QR Code Generator</h1>
        <p class="text-sm text-gray-500">
          Scan or download the generated QR code
        </p>
      </div>

      <a href="<?= previous_url() ?>" class="btn btn-sm btn-outline">
        ← Back
      </a>
    </div>

    <!-- Card -->
    <div class="card bg-base-100 shadow-xl border border-base-300">

      <div class="card-body items-center text-center gap-4">

        <!-- QR Preview -->
        <div class="p-4 bg-white rounded-xl border">
          <img
            src="<?= $qrCodeDataUri ?>"
            alt="QR Code"
            class="w-56 h-56 object-contain"
          >
        </div>

        <!-- Info -->
        <div class="text-sm text-gray-500">
          This QR code is valid and ready to scan.
        </div>

        <!-- Actions -->
        <div class="flex flex-wrap gap-3 mt-2">

          <!-- Download -->
          <a
            href="<?= $qrCodeDataUri ?>"
            download="qr-code.png"
            class="btn btn-primary btn-sm"
          >
            Download
          </a>

          <!-- Open in new tab -->
          <a
            href="<?= $qrCodeDataUri ?>"
            target="_blank"
            class="btn btn-outline btn-sm"
          >
            Open Full Size
          </a>

        </div>

      </div>
    </div>

  </div>

</body>
</html>
