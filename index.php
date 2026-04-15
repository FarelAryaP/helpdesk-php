<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    echo "<div style='color: green'><b>Sukses</b> Laporan dari <b>$nama</b> telah diterima: <i>$laporan</i></div><hr>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Help Desk</title>
</head>
<body>
    <h1>Kirim Laporan</h1>
    <form action="" method="post">
        <label>Nama anda</label><br>
        <input type="text" name="nama" placeholder="Masukkan nama"><br><br>
        
        <label>Isi Laporan</label><br>
        <textarea name="laporan" placeholder="Tulis kendala anda"></textarea><br><br>
        <button type="submit">Kirim sekarang</button>
    </form>
</body>
</html>