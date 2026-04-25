<?php
$conn = mysqli_connect("localhost","root","","sistem_kost");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
