<?php
// xss_vulnerable.php
// WARNING: UNSAFE on purpose. Comments are printed exactly as typed,
// so if a comment contains <script>, the browser RUNS it.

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
    header("Location: xss_vulnerable.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM comments ORDER BY id DESC");
?>
<h1>Vulnerable Comments (XSS)</h1>
<p><a href="index.php">Back to menu</a> | <a href="xss_secure.php">Go to secure version</a></p>
<p style="color:red"><b>This page is unsafe on purpose.</b></p>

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
    // BAD: printing the comment without cleaning it
    echo "<li>" . $row['comment_text'] . "</li>";
}
?>
</ul>

<h3>Try these comments</h3>
<ul>
    <li><code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></li>
    <li><code>&lt;b&gt;bold text&lt;/b&gt;</code> (shows that HTML is being run)</li>
</ul>
<p>The comments are shared with the secure page, so look at that page too.</p>
