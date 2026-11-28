<?php
// dashboard.php
// Only for logged-in users. It has TWO change-password forms:
//   - one without a CSRF token (vulnerable)
//   - one with a CSRF token (protected)

session_start();

// If not logged in, send the visitor to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login_secure.php");
    exit;
}

// A message left by the change-password pages
$flash = "";
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>
<h1>Dashboard</h1>
<p><a href="index.php">Back to menu</a> | <a href="logout.php">Logout</a></p>

<p>Welcome, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>! You are logged in.</p>

<?php if ($flash != "") { ?>
    <h3 style="color:blue"><?php echo htmlspecialchars($flash); ?></h3>
<?php } ?>

<h2>Change password (NO CSRF token) - vulnerable</h2>
<form method="post" action="change_password_vulnerable.php">
    New password: <input type="text" name="new_password">
    <input type="submit" value="Change">
</form>

<h2>Change password (WITH CSRF token) - protected</h2>
<form method="post" action="change_password_secure.php">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    New password: <input type="text" name="new_password">
    <input type="submit" value="Change">
</form>

<h3>CSRF demo</h3>
<p>While logged in, open <a href="csrf_attack.html" target="_blank">the fake attacker page</a>
in a new tab and click its buttons. Then come back here.</p>
<p>(If a demo changes the password, run <code>setup.sql</code> again to reset it.)</p>
