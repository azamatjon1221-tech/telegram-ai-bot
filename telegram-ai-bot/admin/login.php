<?php
session_start();
require __DIR__ . '/../db.php';
$config = require __DIR__ . '/../config.php';
$pdo = getDB($config);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $storedPassword = getSetting($pdo, 'admin_password', $config['admin_password']);

    if (hash_equals($storedPassword, $password)) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = "Parol noto'g'ri!";
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin kirish</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h2>&#129302; Bot Admin Panel</h2>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
        <input type="password" name="password" placeholder="Parolni kiriting" required autofocus>
        <button type="submit">Kirish</button>
    </form>
</div>
</body>
</html>
