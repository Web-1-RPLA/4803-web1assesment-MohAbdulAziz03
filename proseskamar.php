<?php
require_once "koneksi.php";

if (!isset($_POST['nomor_kamar']) || empty($_POST['nomor_kamar'])) {
    echo "<p>NOMOR KAMAR tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['tipe_kamar']) || empty($_POST['tipe_kamar'])) {
    echo "<p>TIPE KAMAR tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['harga_per_malam']) || empty($_POST['harga_per_malam'])) {
    echo "<p>HARGA/MALAM tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['status']) || empty($_POST['status'])) {
    echo "<p>STATUS tidak boleh kosong.</p>";
    exit();
}

$sql = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_malam, status) VALUES ('$_POST[nomor_kamar]', '$_POST[tipe_kamar]', '$_POST[harga_per_malam]', '$_POST[status]')";

if (mysqli_query($conn, $sql)) {
    header("refresh:3;url=kamar.php");
    echo "<p>Data berhasil disimpan.</p>";
} else {
    echo "<p>ups, data gagal disimpan :(</p>";
}
?>