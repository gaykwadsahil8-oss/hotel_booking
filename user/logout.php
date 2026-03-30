<?php
// Session sharu karo
session_start();

// Badha user session variables ne remove karo
session_unset();

// Session ne aakhu destroy kari dyo
session_destroy();

// Logout thaya pachi user ne login page par mokli dyo
header("Location: login.php");
exit();
?>