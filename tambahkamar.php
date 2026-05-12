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
    <h2>Tambah Kamar Baru</h2>
    <form action="proseskamar.php" method="POST">
        Nomor Kamar<br>
        <input type="text" name="nomor_kamar" required><br><br>
        Tipe Kamar<br>
        <select name="tipe_kamar">
            <option value="1">Single</option>
            <option value="2">Double</option>
        </select><br><br>
        Harga/Malam<br>
        <input type="text" name="harga_per_malam" required><br><br>
        Status <br>
        <input type="enum" name="status" required><br><br>

        <input type="submit" value="Simpan Kamar">
        <a href="kamar.php">Batal<a>
    </div>
    </form>
    <footer><p>&copy; 2026 D3 RPLA Telkom University</p></footer>
</body>
</html>