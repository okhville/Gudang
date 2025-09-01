<?php
    include('function.php');

   // $id=$_POST['id'];
    $tanggal=$_POST['tanggal'];
    $id_barang=$_POST['id_barang'];
    $id_jenis=$_POST['id_jenis'];
    $id_karyawan=$_POST['id_karyawan'];
    $jml_keluar=$_POST['stok'];
    $id_warna=$_POST['id_warna'];

    $query="INSERT INTO tb_barang_keluar value(null,'$tanggal','$id_barang','$id_jenis','$id_karyawan','$jml_keluar','$id_warna')";
    $sql = mysqli_query($conn,$query);
    //echo "input data berhasil";
    header("location:keluar.php");

?>