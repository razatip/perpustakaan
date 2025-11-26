<?php

 
$databaseHost = 'localhost'; //nama server
$databaseName = 'data_perpustakaan'; //nama databasenya
$databaseUsername = 'root';
$databasePassword = '';
 
$conn = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName); //conec ke data yang di buat

if (!$conn) { // kalau conec nya eror
    die("Connection failed: " . mysqli_connect_error());
}

 