<?php
require_once "koneksi.php";

if(!isset($_GET['id'])){
    die("ID Berita Tidak Ditemukan");
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tamu WHERE id='$id'");
$data = mysqli_fetch_array($query);

if(!$data) {
    die("Error: Data tidak ditemukan di database.");
}
?>

<!DOCTYPE html>
<html>
<head><title>4903 607062500056 MOHAMMAD ABDUL AZIZ Edit Berita</title></head>
<body>
    <div class="container">
        <h2>Edit Berita</h2>
        <form action="prosesedittamu.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            
            <table>
                <tr>
                    <td>Nama Lengkap</td>
                    <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>" required></td>
                </tr>
                <tr>
                    <td>No KTP</td>
                    <td><input type="text" name="no_ktp" value="<?php echo $data['no_ktp']; ?>" required></td>
                </tr>
                <tr>
                    <td>No HP</td>
                    <td><input type="text" name="no_hp" value="<?php echo $data['no_hp']; ?>" required></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input type="text" name="alamat" value="<?php echo $data['alamat']; ?>" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="Update Tamu"></td>
                </tr>
            </table>
        </form>
    </div>
    <br>
    <a href="index.php">Kembali ke Halaman Utama</a>
</body>
</html>