<?php
// login_vulnerable.php
// WARNING: This page is UNSAFE on purpose. It is open to SQL injection.
// The mistake: the user's input is pasted directly into the SQL query.

include "config.php";

$message = "";
$query = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // BAD: building the query by joining strings together
    $query = "SELECT * FROM users_insecure WHERE username = '$username' AND password = '$password'";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        // The query was broken (for example by a stray quote)
        $message = "SQL error: " . mysqli_error($conn);
    } elseif (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $message = "Login successful! Welcome, " . $row['username'];
    } else {
        $message = "Wrong username or password.";
    }
}
?>
<h1>Vulnerable Login (SQL Injection)</h1>
<p><a href="index.php">Back to menu</a></p>
<p style="color:red"><b>This page is unsafe on purpose.</b></p>

<form method="post">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="text" name="password"><br><br>
    <input type="submit" value="Login">
</form>

<?php if ($message != "") { ?>
    <h3><?php echo $message; ?></h3>
    <p>The query that was run:</p>
    <pre><?php echo htmlspecialchars($query); ?></pre>
<?php } ?>

<h3>Try these attacks</h3>
<ol>
    <li>Username: <code>admin' #</code> and any password.
        (The <code>#</code> turns the rest of the query into a comment, so the password is never checked.)</li>
    <li>Username: <code>x</code> and password: <code>' OR '1'='1</code>
        (The condition is always true, so it matches every user.)</li>
</ol>
<p>Then try the same inputs on the <a href="login_secure.php">secure login</a>.</p>
