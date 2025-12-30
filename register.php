<?php
$mysqli = new mysqli('localhost', 'root', '', 'student_portal');
if ($mysqli->connect_error) {
    die('Database connection error: ' . $mysqli->connect_error);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($student_id === '' || $name === '' || $password === '') {
        $error = 'Please fill all fields.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $mysqli->prepare('INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)');
        if ($stmt === false) {
            $error = 'Prepare failed: ' . $mysqli->error;
        } else {
            $stmt->bind_param('sss', $student_id, $name, $hash);
            if ($stmt->execute()) {
                header('Location: login.php');
                exit;
            } else {
                $error = 'Insert failed: ' . $stmt->error;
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
    <title>Register</title>
    <style>label{display:block;margin-top:8px;}input{padding:6px;width:250px}</style>
</head>
<body>
    <h2>Student Registration</h2>
    <?php if ($error): ?>
        <div style="color:red"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post">
        <label>Student ID<br><input name="student_id" required></label>
        <label>Name<br><input name="name" required></label>
        <label>Password<br><input name="password" type="password" required></label>
        <button type="submit">Register</button>
    </form>
    <p>Already registered? <a href="login.php">Login here</a>.</p>
</body>
</html>
