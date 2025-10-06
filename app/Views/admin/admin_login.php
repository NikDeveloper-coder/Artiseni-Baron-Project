<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded shadow w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center">Admin Login</h2>

    <?php if(session()->get('error')): ?>
        <div class="bg-red-200 text-red-800 p-3 mb-4 rounded">
            <?= session()->get('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/authenticate') ?>" method="post" class="space-y-4">
        <input type="email" name="email" placeholder="Email" value="<?= old('email') ?>" class="w-full border p-2 rounded">
        <input type="password" name="password" placeholder="Password" class="w-full border p-2 rounded">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full hover:bg-blue-700">Login</button>
    </form>
</div>
</body>
</html>
