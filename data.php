<?php 
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "firstlab";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

function getStats($conn) {
    $stats = [];
     $stats['student'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM student"))['c'];
}
?>