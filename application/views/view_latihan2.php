<?php
defined("BASEPATH") OR exit("No direct script access allowed");
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>VISUAL251L2 | Latihan 2</title>
</head>
<body>
    <h3>Form Pendaftaran</h3>
    <form id="frmPendaftaran" name="frmPendaftaran" method="post" action="http://localhost/ci3/index.php/welcome/proses_latihan2">

        <!-- input field -->
        <br><input type="text" id="nim" name="nim" value="" placeholder="Masukkan NIM...">
        <br><input type="text" id="nama" name="nama" value="" placeholder="Masukkan Nama...">

        <!-- input radio -->    
        <br><input type="radio" id="jeniskelamin" name="jeniskelamin" value="Pria" >Pria
        <input type="radio" id="jeniskelamin" name="jeniskelamin" value="Wanita" >Wanita

        <!-- input combobox -->
        <br>
        <select id="angkatan" name="angkatan">
            <option value="">Pilih Angkatan...</option>
            <option value="2018">2018</option>
            <option value="2019">2019</option>
            <option value="2020">2020</option>
            <option value="2021">2021</option>
            <option value="2022">2022</option>
            <option value="2023">2023</option>
            <option value="2024">2024</option>
            <option value="2025" selected>2025</option>
        </select>

        <!-- input checkbox-->
        <br><input type="checkbox" id="minat[]" name="minat[]" value="Pengolahan Citra">Pengolahan Citra
        <br><input type="checkbox" id="minat[]" name="minat[]" value="Sains Data" checked>Sains Data
        <br><input type="checkbox" id="minat[]" name="minat[]" value="Pengolahan Bahasa Alami" >Pengolahan Bahasa Alami
        <br><input type="checkbox" id="minat[]" name="minat[]" value="Sistem Terdistribusi" >Sistem Terdistribusi

        <!-- input textarea-->
        <br>
        <textarea id="alamat" name="alamat" rows="5" cols="50" placeholder="Masukkan Alamat..."></textarea>

        <!-- submit button-->
        <br>
        <input type ="submit" id="submit" name="submit" value="Daftar">
    </form>
</body>
</html>