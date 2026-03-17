<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Page Not Found</title>

  <!-- Favicon -->
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="/assets/css/error.css">
</head>

<body class="min-h-screen flex flex-col items-center justify-center text-slate-800 relative overflow-hidden">

  <!-- Gradient background -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-slate-100"></div>

  <!-- Floating circles for subtle motion -->
  <div class="absolute w-72 h-72 bg-blue-100 rounded-full blur-3xl opacity-40 top-10 left-10 floating"></div>
  <div class="absolute w-96 h-96 bg-indigo-100 rounded-full blur-3xl opacity-40 bottom-10 right-10 floating-delayed"></div>

  <!-- Main Content -->
  <div class="relative z-10 text-center px-6 max-w-lg bg-white/70 backdrop-blur-lg rounded-3xl shadow-xl p-10 border border-white/40">

    <h1 class="text-8xl font-extrabold text-slate-900 tracking-tight">404</h1>
    <h2 class="text-2xl font-semibold text-slate-700 mt-2">Oops! Page Not Found</h2>

    <p class="text-slate-500 mt-4 leading-relaxed">
      We can’t seem to find the page you’re looking for.<br>
      It might have been moved, deleted, or never existed.
    </p>

    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
      <a href="/" class="action-button bg-blue-600 text-white font-semibold py-3 px-8 rounded-full hover:bg-blue-700 shadow-md">
        <i class="fas fa-home mr-2"></i> Back to Home
      </a>

    </div>
  </div>

</body>
</html>
