<?php
// index.php - the main menu
session_start();
?>
<h1>Secure Login Lab</h1>
<p>A demo of common web attacks and how to defend against them.</p>
<p><b>Run this project only on your own computer (localhost).</b>
The "vulnerable" pages are unsafe on purpose.</p>

<?php if (isset($_SESSION['user_id'])) { ?>
    <p>You are logged in as <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>
    (<a href="dashboard.php">dashboard</a> | <a href="logout.php">logout</a>)</p>
<?php } ?>

<h2>1. SQL Injection</h2>
<ul>
    <li><a href="login_vulnerable.php">Vulnerable login</a> (attack works)</li>
    <li><a href="login_secure.php">Secure login</a> (attack fails)</li>
</ul>

<h2>2. Cross-Site Scripting (XSS)</h2>
<ul>
    <li><a href="xss_vulnerable.php">Vulnerable comments page</a></li>
    <li><a href="xss_secure.php">Secure comments page</a></li>
</ul>

<h2>3. CSRF</h2>
<ul>
    <li>First log in with the <a href="login_secure.php">secure login</a>, then open the
    <a href="dashboard.php">dashboard</a> (it has a change-password form with and without a token).</li>
    <li><a href="csrf_attack.html">Fake "attacker" page</a> (open it while logged in)</li>
</ul>

<h2>4. Brute-force lockout</h2>
<ul>
    <li>Use the <a href="login_secure.php">secure login</a> and type a wrong password 3 times.</li>
</ul>

<h2>Test accounts</h2>
<p>admin / admin123 &nbsp;&nbsp; student / student123</p>
