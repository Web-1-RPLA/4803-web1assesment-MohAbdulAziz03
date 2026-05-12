<?php
require_once "koneksi.php";

if (!isset($_POST['nama']) || empty($_POST['nama'])) {
    echo "<p>NAMA tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['no_ktp']) || empty($_POST['no_ktp'])) {
    echo "<p>NO KTP tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['no_hp']) || empty($_POST['no_hp'])) {
    echo "<p>NO HP tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['alamat']) || empty($_POST['alamat'])) {
    echo "<p>ALAMAT tidak boleh kosong.</p>";
    exit();
}

$sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat) VALUES ('$_POST[nama]', '$_POST[no_ktp]', '$_POST[no_hp]', '$_POST[alamat]')";

if (mysqli_query($conn, $sql)) {
    header("refresh:3;url=tamu.php");
    echo "<p>Data berhasil disimpan.</p>";
} else {
    echo "<p>ups, data gagal disimpan :(</p>";
}
?>