<?php
    //koneksi
    include('koneksi.php');

    //mengambil data dari form
    $judul = $_POST['judul'];

    //simpan data ke database
    $sql = "insert into list (judul) values ('$judul')";
    mysqli_query($koneksi, $sql) or die("gagal SQL");
    
    //pindah halaman ke index
    header('location:index.php');
?>