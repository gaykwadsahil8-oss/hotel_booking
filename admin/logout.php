<?php
// Session sharu karo
session_start();

// Badha session variables ne remove karo
session_unset();

// Session ne aakhu destroy kari dyo
session_destroy();

// Logout thaya pachi sidha login page par mokli dyo
header("Location: admin_login.php");
exit();
?>