<?php 
include "koneksi.php";

$judul_buku = $_GET["judul_buku"];
$penulis_buku = $_GET["penulis_buku"];
$tahun_terbit = $_GET["tahun_terbit"];
$status = $_GET["status"];
$user_id = 1; // misal user id dari sesi login

$sql = "INSERT INTO buku(user_id, judul_buku, penulis_buku, tahun_terbit, status) 
        VALUES ('$user_id', '$judul_buku', '$penulis_buku', '$tahun_terbit', 'belum dibaca')";

$query = mysqli_query($conn, $sql);

if($query){
    header ("location:index.php?tambah=sukses");
}else{
    header ("location:index.php?tambah=gagal");
}
?>