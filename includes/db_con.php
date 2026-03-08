<?php
// Define database connection constants (corrected for your setup)
define('HOSTNAME', "localhost");
define('USERNAME', "root");  // MySQL username (XAMPP default)
define('PASSWORD', "");      // MySQL password (XAMPP default is empty)
define("DATABASE", "recruitment_db");  // Your database name

// Create a connection to the database
$conn = mysqli_connect(HOSTNAME, USERNAME, PASSWORD, DATABASE);

// Check if the connection is successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>