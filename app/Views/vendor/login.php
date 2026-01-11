<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vendor Login</title>
<link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">

<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="rounded-xl border border-gray-200 py-8 px-6 max-w-md w-full bg-white shadow">

    <!-- Icon -->
    <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-blue-100">
        <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
            </path>
        </svg>
    </div>

    <h3 class="mb-6 text-center text-xl font-bold text-gray-800">
        Vendor Login
    </h3>

    <!-- Error Message -->
    <?php if (session()->get('error')): ?>
        <div class="mb-4 rounded bg-red-100 px-4 py-3 text-sm text-red-700">
            <?= session()->get('error') ?>
        </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form action="<?= base_url('vendor/authenticate') ?>" method="post">
        
        <div class="mb-4">
            <label class="mb-1 block text-sm font-medium text-gray-700">
                Email
            </label>
            <input
                type="email"
                name="email"
                value="<?= old('email') ?>"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 outline-none transition
                       focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
            />
        </div>

        <div class="mb-6">
            <label class="mb-1 block text-sm font-medium text-gray-700">
                Password
            </label>
            <input
                type="password"
                name="password"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 outline-none transition
                       focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
            />
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-blue-500 px-4 py-2 font-medium text-white
                   transition duration-300 hover:bg-blue-600">
            Sign In
        </button>

    </form>

</div>

</body>
</html>
