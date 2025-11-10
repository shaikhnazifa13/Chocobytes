<?php
$servername = "localhost"; // Or your MySQL server's IP address/hostname
$username = "root";
$password = "";
$dbname = "chocobyte_db";
?>

<?php
$conn = new mysqli($servername, $username, $password, $dbname);
?>

<?php
if (!$conn) {
    echo "Connected not successfully using MySQLi!";
}
?>