<?php
// config.php
// Every page that needs the database includes this file.

$host = "localhost";
$db_user = "root";                         // default local MySQL user
$db_pass = "";                             // default local MySQL password
$db_name = "secure_login_lab";             // database created by setup.sql

// Newer PHP versions stop the page with a big error when a query is wrong.
// We turn that off, because on the vulnerable page we WANT to see
// what happens when the query breaks.
mysqli_report(MYSQLI_REPORT_OFF);

// Try to connect to MySQL
$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

// If the connection failed, stop and show the error
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
