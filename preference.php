<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$applied = $_COOKIE['theme'] ?? 'light';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $value = ($_POST['theme'] ?? 'light') === 'dark' ? 'dark' : 'light';
    setcookie('theme', $value, time() + 86400 * 30, '/');
    // make the change immediately for this request
    $_COOKIE['theme'] = $value;
    $applied = $value;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Preferences</title>
    <style>label{display:block;margin-top:8px;}button{margin-top:8px}</style>
</head>
<body>
    <h2>Preferences</h2>
    <form method="post">
        <label><input type="radio" name="theme" value="light" <?=($applied==='light'?'checked':'')?>> Light</label>
        <label><input type="radio" name="theme" value="dark" <?=($applied==='dark'?'checked':'')?>> Dark</label>
        <button type="submit">Save Preference</button>
    </form>
    <p>Current theme: <strong><?=htmlspecialchars($applied)?></strong></p>
    <p><a href="dashboard.php">Back to dashboard</a></p>
</body>
</html>
