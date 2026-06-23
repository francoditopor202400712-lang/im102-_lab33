<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
requireLogin();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Report</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f8; color:#333 }
        .wrap { max-width:900px; margin:40px auto; background:#fff; padding:20px; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.08) }
        table { width:100%; border-collapse:collapse }
        th, td { padding:8px 10px; border-bottom:1px solid #eee }
    </style>
</head>
<body>

<div class="wrap">
    <h1>Reports</h1>

    <p>Welcome, <?php echo htmlspecialchars(getUsername()); ?>. This page is protected by `requireLogin()`.</p>

    <h3>Sample Report</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Value</th></tr>
        </thead>
        <tbody>
            <tr><td>1</td><td>Example A</td><td>42</td></tr>
            <tr><td>2</td><td>Example B</td><td>99</td></tr>
        </tbody>
    </table>

    <p><a href="index.php">Back to Dashboard</a> | <a href="logout.php">Logout</a></p>
</div>

</body>
</html>
