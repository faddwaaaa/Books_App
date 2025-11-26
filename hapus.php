<?php
include "koneksi.php";

$id_buku = $_GET['id'];
$sql = "DELETE FROM buku WHERE id = '$id_buku'";
$query = mysqli_query($koneksi,$sql);

if($query){
    header("location:index.php?hapus=sukses");
    exit;
} else {
    header("location:index.php?hapus=gagal");
}
?>