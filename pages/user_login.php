<?php
session_start();
include('../config/dbconn.php');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: user_login_page.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    $_SESSION['msg'] = "Please fill in all fields.";
    header('Location: user_login_page.php');
    exit;
}

// Use a prepared statement to prevent SQL injection
$stmt = mysqli_prepare($dbconn, "SELECT user_id, username, full_name, password FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($user && password_verify($password, $user['password'])) {
    // Regenerate session ID on login to prevent session fixation
    session_regenerate_id(true);

    $_SESSION['id']        = $user['user_id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];

    // Log the login event
    $date   = date("Y-m-d H:i:s");
    $uid    = $user['user_id'];
    $action = "logged in";
    $log    = mysqli_prepare($dbconn, "INSERT INTO logs (user_id, action, date) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($log, "iss", $uid, $action, $date);
    mysqli_stmt_execute($log);
    mysqli_stmt_close($log);

    header('Location: user_index.php');
    exit;
} else {
    $_SESSION['msg'] = "Invalid username or password. Please try again.";
    header('Location: user_login_page.php');
    exit;
}
