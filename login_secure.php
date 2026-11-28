<?php
// login_secure.php
// The SAFE login. It uses:
//   1. Prepared statements   (stops SQL injection)
//   2. password_verify()     (checks the hashed password)
//   3. A CSRF token          (checks the form really came from our page)
//   4. A lockout             (3 wrong passwords = locked for 1 minute)

session_start();
include "config.php";

$max_attempts = 3;      // wrong passwords allowed
$lock_seconds = 60;     // how long the account stays locked

// Set failed_attempts back to 0 and remove the lock for one user
function reset_attempts($conn, $user_id) {
    $stmt = mysqli_prepare($conn, "UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
}

// Make a CSRF token for this visitor if they do not have one yet
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Step 1: check the CSRF token
    $token = $_POST['csrf_token'] ?? "";
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $message = "Invalid CSRF token. Request blocked.";
    } else {

        $username = $_POST['username'] ?? "";
        $password = $_POST['password'] ?? "";

        // Step 2: find the user with a PREPARED statement.
        // The ? is a placeholder. The input is sent separately from the SQL,
        // so it can never change the meaning of the query.
        $stmt = mysqli_prepare($conn, "SELECT id, username, password_hash, failed_attempts, locked_until FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if (!$user) {
            // Same message as a wrong password, so attackers cannot tell
            // which usernames exist.
            $message = "Wrong username or password.";
        } else {

            // Step 3: is this account locked right now?
            $now = time();
            $locked = false;

            if ($user['locked_until'] != null) {
                $unlock_time = strtotime($user['locked_until']);
                if ($unlock_time > $now) {
                    $locked = true;
                    $seconds_left = $unlock_time - $now;
                } else {
                    // The lock time is over, start fresh
                    reset_attempts($conn, $user['id']);
                    $user['failed_attempts'] = 0;
                }
            }

            if ($locked) {
                $message = "Account locked. Try again in $seconds_left seconds.";
            } else {

                // Step 4: check the password against the stored hash
                if (password_verify($password, $user['password_hash'])) {
                    // Correct password
                    reset_attempts($conn, $user['id']);
                    session_regenerate_id(true);   // new session id after login
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header("Location: dashboard.php");
                    exit;
                } else {
                    // Wrong password: count it
                    $attempts = $user['failed_attempts'] + 1;

                    if ($attempts >= $max_attempts) {
                        // Too many wrong tries: lock the account
                        $locked_until = date("Y-m-d H:i:s", $now + $lock_seconds);
                        $stmt = mysqli_prepare($conn, "UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?");
                        mysqli_stmt_bind_param($stmt, "isi", $attempts, $locked_until, $user['id']);
                        mysqli_stmt_execute($stmt);
                        $message = "Too many wrong attempts. Account locked for $lock_seconds seconds.";
                    } else {
                        $stmt = mysqli_prepare($conn, "UPDATE users SET failed_attempts = ? WHERE id = ?");
                        mysqli_stmt_bind_param($stmt, "ii", $attempts, $user['id']);
                        mysqli_stmt_execute($stmt);
                        $left = $max_attempts - $attempts;
                        $message = "Wrong username or password. $left attempt(s) left.";
                    }
                }
            }
        }
    }
}
?>
<h1>Secure Login</h1>
<p><a href="index.php">Back to menu</a></p>

<form method="post">
    <!-- Hidden field that carries the CSRF token -->
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <input type="submit" value="Login">
</form>

<?php if ($message != "") { ?>
    <h3 style="color:red"><?php echo htmlspecialchars($message); ?></h3>
<?php } ?>

<h3>Things to try</h3>
<ol>
    <li>Log in with admin / admin123.</li>
    <li>Try the SQL injection inputs from the vulnerable page. They fail here.</li>
    <li>Type a wrong password 3 times to see the lockout.</li>
</ol>
