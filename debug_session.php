<?php
session_start();

echo "<h2>Session Debug Information</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n\n";
echo "Session Data:\n";
print_r($_SESSION);
echo "\n\nSession Status: " . (isset($_SESSION['user_id']) ? 'LOGGED IN' : 'NOT LOGGED IN') . "\n";

if (isset($_SESSION['user_id'])) {
    echo "User ID: " . $_SESSION['user_id'] . "\n";
    echo "User Name: " . $_SESSION['full_name'] . "\n";
    echo "User Type: " . $_SESSION['user_type'] . "\n";
    echo "Email: " . $_SESSION['email'] . "\n";
} else {
    echo "\nNO SESSION FOUND - User needs to login\n";
}
echo "</pre>";

echo "<hr>";
echo "<a href='login.php'>Go to Login</a> | ";
echo "<a href='index.php'>Go to Home</a> | ";
echo "<a href='operator_dashboard.php'>Go to Dashboard</a>";
?>