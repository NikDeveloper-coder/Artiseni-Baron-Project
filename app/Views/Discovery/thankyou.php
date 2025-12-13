<!DOCTYPE html>
<html>
<head>
    <title>Thank You</title>
</head>
<body>
    <h1>🎉 Thank You, <?= esc($booking['name']) ?>!</h1>
    <p>Your booking for <b><?= esc($booking['package']) ?></b> is confirmed.</p>
    <p>Status: <b><?= esc($booking['status']) ?></b></p>
    <p>We’ve also sent a confirmation email to <b><?= esc($booking['email']) ?></b>.</p>

    <script>
        // Redirect after 3 seconds
        setTimeout(function() {
            window.location.href = '<?= base_url('/') ?>'; // Change to your desired URL
        }, 3000);
    </script>
</body>
</html>
