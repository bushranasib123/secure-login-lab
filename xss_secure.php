<?php
// xss_secure.php
// The SAFE version. The only difference is htmlspecialchars() when printing.
// It turns < and > into harmless text, so the browser shows the code
// instead of running it.

include "config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (($_POST['action'] ?? "") == "clear") {
        mysqli_query($conn, "DELETE FROM comments");
    } else {
        $text = $_POST['comment'] ?? "";
        $stmt = mysqli_prepare($conn, "INSERT INTO comments (comment_text) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $text);
        mysqli_stmt_execute($stmt);
    }
    header("Location: xss_secure.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM comments ORDER BY id DESC");
?>
<h1>Secure Comments (XSS protected)</h1>
<p><a href="index.php">Back to menu</a> | <a href="xss_vulnerable.php">Go to vulnerable version</a></p>

<form method="post">
    Comment: <input type="text" name="comment" size="50">
    <input type="submit" value="Post">
</form>

<form method="post">
    <input type="hidden" name="action" value="clear">
    <input type="submit" value="Clear all comments">
</form>

<h3>Comments</h3>
<ul>
<?php
while ($row = mysqli_fetch_assoc($result)) {
    // GOOD: htmlspecialchars() makes the comment safe to print
    echo "<li>" . htmlspecialchars($row['comment_text']) . "</li>";
}
?>
</ul>

<p>Post the same <code>&lt;script&gt;</code> comment here. It is shown as plain text and does not run.</p>
<p><b>Note:</b> the vulnerable page shares these comments. If a script comment is saved,
it will pop up there. Use "Clear all comments" to remove it.</p>
