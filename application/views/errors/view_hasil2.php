<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>VISUAL251L1 | Hasil Latihan 2</title>
</head>
<body>
    <h3>Hasil Pendaftaran</h3>
    <br> NIM : <?php echo $nim; ?>
    <br> Nama : <?php echo $nama; ?>
    <br> Jenis Kelamin : <?php echo $jeniskelamin; ?>
    <br> Angkatan : <?php echo $angkatan; ?>
    <br> Minat : <?php 
        foreach ($minat as $min) {
            echo $min . ", ";
        }
        ?>
    <br> Alamat : <?php echo $alamat; ?>

    <br><a href="http://localhost/ci3/index.php/welcome/show_latihan2">Kembali Ke Form Pendaftaran</a>
</body>