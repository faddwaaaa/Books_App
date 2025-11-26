<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $cek = mysqli_query($conn, "SELECT status FROM buku WHERE id = '$id'");
    $row = mysqli_fetch_assoc($cek);

    if($row){
        $statusBaru = ($row['status'] == "belum dibaca") ? "sudah dibaca" : "belum dibaca";
        mysqli_query($conn, "UPDATE buku SET status = '$statusBaru' WHERE id = '$id'");
    }
}

header("Location: index.php");
?>