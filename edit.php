<?php
include 'koneksi.php';
include 'index.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id = '$id'");
$row = mysqli_fetch_array($data);

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    $update = "UPDATE pengaduan SET nama = '$nama', laporan = '$laporan' WHERE id = '$id'";
    if (mysqli_query($conn, $update)) {
        header("location: index.php");
    }
}
?>

<h2></h2>
<form action="" method="post">
    <label for="">Nama</label>
    <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br><br>
    <label for="">Laporan</label>
    <textarea name="laporan"><?php echo $row['laporan']; ?></textarea><br><br>
    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
</form>
