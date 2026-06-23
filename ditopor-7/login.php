<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Invalid username or password.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password_hash, role FROM users WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {
                $stmt->bind_result($user_id, $user_name, $password_hash, $user_role);
                $stmt->fetch();

                if (password_verify($password, $password_hash)) {
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $user_name;
                    $_SESSION['role'] = $user_role;

                    header('Location: index.php');
                    exit;
                }
            }

            $stmt->close();
        }

        $error = 'Invalid username or password.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f8; color:#333; }
        .container { max-width:400px; margin:60px auto; background:#fff; padding:20px; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        h2 { margin-top:0 }
        label { display:block; margin-bottom:6px }
        input[type=text], input[type=password] { width:100%; padding:8px; margin-bottom:12px; border:1px solid #ddd; border-radius:4px }
        button { background:#007bff; color:#fff; padding:10px 14px; border:none; border-radius:4px; cursor:pointer }
        .error { color:#b00020; margin-bottom:12px }
        .muted { font-size:0.9em; color:#666; margin-top:12px }
    </style>
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <button type="submit">Login</button>
    </form>

    <div class="muted">Don't have an account? <a href="register.php">Register</a></div>
</div>

</body>
</html>