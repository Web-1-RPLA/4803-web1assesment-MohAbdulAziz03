<?php
require_once "koneksi.php";

if (!isset($_POST['id_tamu']) || empty($_POST['id_tamu'])) {
    echo "<p>Tamu tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['id_kamar']) || empty($_POST['id_kamar'])) {
    echo "<p>Kamar tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['tanggal_checkin']) || empty($_POST['tanggal_checkin'])) {
    echo "<p>Tanggal Check-in tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['tanggal_checkout']) || empty($_POST['tanggal_checkout'])) {
    echo "<p>Tanggal Check-Out tidak boleh kosong.</p>";
    exit();
}


if (!isset($_POST['status']) || empty($_POST['status'])) {
    echo "<p>Status tidak boleh kosong.</p>";
    exit();
}

$sql = "INSERT INTO reservasi (id_tamu, id_kamar, tanggal_checkin, tanggal_checkout, status) VALUES ('$_POST[id_tamu]', '$_POST[id_kamar]', '$_POST[tanggal_checkin]', '$_POST[tanggal_checkout]', '$_POST[status]')
        INNER JOIN tamu ON tamu.nama INNER JOIN kamar ON kamar.nomor_kamar";

if (mysqli_query($conn, $sql)) {
    header("refresh:3;url=reservasi.php");
    echo "<p>Data berhasil disimpan.</p>";
} else {
    echo "<p>ups, data gagal disimpan :(</p>";
}
?>