<?php

$host = 'localhost';
$user = 'root'; 
$password = '';
$db   = 'crud_51423323';

$conn = mysqli_connect($host, $user, $password, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>