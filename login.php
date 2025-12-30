<?php
session_start();
$mysqli = new mysqli('localhost', 'root', '', 'workshop7arv');
if ($mysqli->connect_error) {
    die('Database connection error: ' . $mysqli->connect_error);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($student_id === '' || $password === '') {
        $error = 'Please enter student ID and password.';
    } else {
        $stmt = $mysqli->prepare('SELECT password, name FROM students WHERE student_id = ?');
        if ($stmt === false) {
            $error = 'Prepare failed: ' . $mysqli->error;
        } else {
            $stmt->bind_param('s', $student_id);
            $stmt->execute();
            $stmt->bind_result($stored_hash, $name);
            if ($stmt->fetch()) {
                if (password_verify($password, $stored_hash)) {
                    $_SESSION['logged_in'] = true;
                    $_SESSION['student_id'] = $student_id;
                    $_SESSION['name'] = $name;
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = 'Invalid credentials.';
                }
            } else {
                $error = 'Student not found.';
            }
            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <style>label{display:block;margin-top:8px;}input{padding:6px;width:250px}</style>
</head>
<body>
    <h2>Student Login</h2>
    <?php if ($error): ?>
        <div style="color:red"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post">
        <label>Student ID<br><input name="student_id" required></label>
        <label>Password<br><input name="password" type="password" required></label>
        <button type="submit">Login</button>
    </form>
    <p>New user? <a href="register.php">Register here</a>.</p>
</body>
</html>
