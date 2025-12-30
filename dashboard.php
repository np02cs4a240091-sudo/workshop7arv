<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';
$bg = ($theme === 'dark') ? '#111' : '#fff';
$fg = ($theme === 'dark') ? '#eee' : '#111';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <style>
        body { background: <?=htmlspecialchars($bg)?>; color: <?=htmlspecialchars($fg)?>; font-family: Arial, sans-serif; }
        a { color: <?=($theme === 'dark' ? '#9cf' : '#06c')?>; }
        nav { margin-bottom: 20px; }
    </style>
</head>
<body>
    <nav>
        <a href="dashboard.php">Home</a> | 
        <a href="preference.php">Preferences</a> | 
        <a href="logout.php">Logout</a>
    </nav>
    <h1>Welcome</h1>
    <p>Hello, <?=htmlspecialchars($_SESSION['name'] ?? $_SESSION['student_id'])?>!</p>
    <p>Current theme: <strong><?=htmlspecialchars($theme)?></strong></p>
</body>
</html>
