<?php
// change_password_vulnerable.php
// WARNING: UNSAFE on purpose. It trusts any POST request from a logged-in
// browser. It does not check a CSRF token, so another website can trick
// the browser into sending this request.

session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login_secure.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = $_POST['new_password'] ?? "";

    if (strlen($new_password) < 6) {
        $_SESSION['flash'] = "Password must be at least 6 characters.";
    } else {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $hash, $_SESSION['user_id']);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = "Password changed (vulnerable version, no token was checked!).";
    }
}

header("Location: dashboard.php");
exit;
?>
