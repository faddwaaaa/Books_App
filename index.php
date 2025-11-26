<?php 
include "koneksi.php";

$queryBelum = mysqli_query($conn, "SELECT * FROM buku WHERE status = 'belum dibaca'");
$querySelesai = mysqli_query($conn, "SELECT * FROM buku WHERE status = 'sudah dibaca'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Books App</h2>

    <div class="form">
        <form action="tambah.php" method="GET">
            <label>Judul Buku</label>
            <input type="text" name="judul_buku" id=""><br>

            <label>Penulis Buku</label>
            <input type="text" name="penulis_buku" id=""><br>

            <label>Tahun Terbit</label>
            <input type="text" name="tahun_terbit" id=""><br>

            <input type="submit" value="Simpan">
        </form>
    </div>
    
    <h1>Belum Selesai Baca</h1>
    <div class="card-wrapper">
        <div class="kartu">
            <?php while ($buku = mysqli_fetch_assoc($queryBelum)) { ?>
                <div class="card">
                    <div class="tanggal">
                        <p><?= $buku['tanggal'] ?></p>
                    </div>
                    <p><b>Judul Buku:</b> <?= $buku['judul_buku'] ?></p>
                    <p><b>Penulis Buku:</b> <?= $buku['penulis_buku'] ?></p>
                    <p><b>Tahun Terbit:</b> <?= $buku['tahun_terbit'] ?></p>
                    <a href="update.php?id=<?= $buku['id'] ?>" class="button">Selesai Baca</a>
                    <a href="hapus.php?id=<?= $buku['id'] ?>" class="button">Hapus</a>
                </div>
            <?php } ?>
        </div>
    </div>
    
    <h1>Selesai Baca</h1>           
    <div class="card-wrapper">
        <div class="kartu">
            <?php while ($buku = mysqli_fetch_assoc($querySelesai)) { ?>
                <div class="card">
                     <div class="tanggal">
                        <p><?= $buku['tanggal'] ?></p>
                    </div>
                    <p><b>Judul Buku:</b> <?= $buku['judul_buku'] ?></p>
                    <p><b>Penulis Buku:</b> <?= $buku['penulis_buku'] ?></p>
                    <p><b>Tahun Terbit:</b> <?= $buku['tahun_terbit'] ?></p>
                    <a href="update.php?id=<?= $buku['id'] ?>">Belum Selesai</a>
                    <a href="hapus.php?id=<?= $buku['id'] ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                </div>
            <?php } ?>
        </div>
    </div>
 </body>
</html>