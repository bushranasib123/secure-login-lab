<?php
// change_password_secure.php
// The SAFE version. It checks the CSRF token before changing anything.
// A fake page on another website cannot know the token, so it is blocked.

session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login_secure.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Check the CSRF token first
    $token = $_POST['csrf_token'] ?? "";
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['flash'] = "Blocked! Invalid CSRF token. Password NOT changed.";
        header("Location: dashboard.php");
        exit;
    }

    $new_password = $_POST['new_password'] ?? "";

    if (strlen($new_password) < 6) {
        $_SESSION['flash'] = "Password must be at least 6 characters.";
    } else {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $hash, $_SESSION['user_id']);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = "Password changed (protected version, token was valid).";
    }
}

header("Location: dashboard.php");
exit;
?>
