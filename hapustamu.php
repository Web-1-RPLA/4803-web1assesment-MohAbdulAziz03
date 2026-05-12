<?php
require_once "koneksi.php";

$sql = "DELETE FROM tamu WHERE id=" . $_GET['id'];

if (mysqli_query($conn, $sql)) {
    header("refresh:3;url=tamu.php");
    echo "<p>Data berhasil di hapus.</p>";
} else {
    echo "Ups, data gagal di hapus";
}
