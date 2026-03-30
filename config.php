<?php
// Database details
$servername = "localhost";
$username = "root";      // XAMPP ma default 'root' hoy che
$password = "";          // XAMPP ma default password empty hoy che
$dbname = "stay_easy_db"; // Tame phpMyAdmin ma je naam rakhyu hoy te

// Connection create karo
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Connection check karo
if (!$conn) {
    // Jo connection fail thay to error batavse
    die("Connection failed: " . mysqli_connect_error());
}

// Jo tame aa file run karo ane kai screen par na aave, e-no matlab ke connection SUCCESS che!
?>