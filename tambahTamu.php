<!DOCTYPE html>
<html>
<head><title>4903 607062500056 MOHAMMAD ABDUL AZIZ</title></head>
<style>
        body {font-family: Arial, sans-serif; background-color: #f8f1e9; margin:0; padding:0;}
        header {background-color: #8B4513; color: white; padding: 25px 0; text-align:center;}
        nav {background-color: #343a40; overflow:hidden;}
        nav a {float:left; display:block; color:white; padding:14px 20px; text-decoration:none;}
        nav a:hover {background-color:#ddd; color:black;}
        .content {text-align:center; margin-top:60px; padding:20px;}
        footer {background-color:#343a40; color:white; padding:12px; text-align:center; position:fixed; bottom:0; width:100%;}
        div {
            text-align:center; background-color: #c17742; color: black; padding: 1px 0; text-align:center;
        }
    </style>
<body><br>
    <div>
    <h2>Tambah Tamu Baru</h2>
    <form action="prosestamu.php" method="POST">
        Nama Lengkap <br>
        <input type="text" name="nama" required><br><br>
        No KTP<br>
        <input type="text" name="no_ktp" required><br><br>
        No HP <br>
        <input type="text" name="no_hp" required><br><br>
        Alamat <br>
        <input type="text" name="alamat" required><br><br>
        <input type="submit" value="Simpan Tamu">
        <a href="tamu.php">Batal<a>
        <footer><p>&copy; 2026 D3 RPLA Telkom University</p></footer>
    </div>
    </form>
</body>
</html>