<?php
session_start();


$conn = mysqli_connect("localhost", "root","","stockbarang");


if(isset($_POST['addnewbarang'])){
    $id_karyawan= $_POST['id_karyawan'];
    $id_jenis= $_POST['id_jenis'];
    $idbarang= $_POST['id_barang'];
    $stok= $_POST['stok'];
    $tanggal= $_POST['tanggal'];

    $addtotable = mysqli_query($conn, "insert into tb_barang(id_karyawan,id_jenis,id_barang,stok,tanggal) values('$id_karyawan','$id_jenis','$id_barang','$stok','$tanggal')");
    if($addtotable){
        header('location:masuk.php');
    } else {
        echo 'Gagal';
        header('location:index.php');
    }
}

?>