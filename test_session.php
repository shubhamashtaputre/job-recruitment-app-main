<?php
session_start();
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (isset($_SESSION['user_id']) || isset($_SESSION['username'])) {
    echo "Session is active! User ID: " . ($_SESSION['user_id'] ?? 'not set');
} else {
    echo "No session found after login.";
}
?>