<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4903 607062500056 MOHAMMAD ABDUL AZIZ</title>
    <style>
    body {font-family: Arial, sans-serif; background-color: #f8f1e9; margin:0; padding:0;}
        header {background-color: #c17742; color: white; padding: 25px 0; text-align:center;}
        nav {background-color: #343a40; overflow:hidden;}
        nav a {float:left; display:block; color:white; padding:14px 20px; text-decoration:none;}
        nav a:hover {background-color:#ddd; color:black;}
        .content {text-align:center; margin-top:60px; padding:20px;}
        footer {background-color:#343a40; color:white; padding:12px; text-align:center; position:fixed; bottom:0; width:100%;}

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .write-diary-button {
            display: inline-block;
            padding: 10px 20px;
            margin: 20px auto;
            background-color: #4e4125;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            font-size: 18px;
            border: 2px solid #483526;
            text-align: center;
            max-width: 200px
        }
        .write-diary-button:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .write-diary-button:active {
            transform: translateY(1px);
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #493a19;
            color: #fff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .empty-message {
            text-align: center;
            margin-top: 20px;
            color: #555;
        }
    </style>
</head>
<body>
    <header><h1>Data Kamar</h1></header>
    <nav>
    <a href="index.php">Home</a>
    <a href="tambahkamar.php">Tambah Kamar</a>
    </nav>

    <?php
    require_once "koneksi.php";

    $sql = "SELECT * FROM kamar ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {
    ?>

        <script>
            function confirmDelete() {
                return confirm("Hapus data ini?");
            }
        </script>

        <table>
            <tr>
                <th>ID</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php
            $nomor = 0;
            while ($row_db = mysqli_fetch_assoc($result)) {
                $row = array_change_key_case($row_db, CASE_LOWER);
                $nomor++;
            ?>
                <tr>
                    <td><?php echo $nomor; ?></td>
                    <td><b><?php echo $row['nomor_kamar']; ?></td></b><br>
                    <td><?php echo $row['tipe_kamar']; ?></td>
                    <td><?php echo $row['harga_per_malam']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <a href="editkamar.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="hapuskamar.php?id=<?php echo $row['id']; ?>" onclick="return confirmDelete()">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </table>

    <?php
    } else {
        echo '<div class="empty-message">Belum ada data kamar</div>';
    }
    ?>
    <footer><p>&copy; 2026 D3 RPLA Telkom University</p></footer>
</body>
</html>
