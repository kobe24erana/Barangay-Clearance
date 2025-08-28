<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$full_name = $_SESSION['full_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barangay Clearance</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="data:,">
</head>
<body>
    <header class="topbar">
        <div class="container flex between center">
            <div class="logo">Barangay Clearance</div>
            <nav>
                <a class="btn btn-link" href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="card">
            <h2>Welcome, <?= htmlspecialchars($full_name) ?>!</h2>
            <p class="muted">This is your dashboard. From here, you can expand features such as requesting a barangay clearance, tracking delivery, and managing your profile.</p>
        </div>
    </main>
</body>
</html>


