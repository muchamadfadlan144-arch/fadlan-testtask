<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "blogspots"
);

if(!$conn){
    die("Koneksi gagal");
}
?>