<?php
// logout.php - ends the session and goes back to the menu
session_start();
session_destroy();
header("Location: index.php");
exit;
?>
