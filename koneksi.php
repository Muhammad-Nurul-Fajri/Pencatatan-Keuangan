<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "pencatatan_keuangan";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}