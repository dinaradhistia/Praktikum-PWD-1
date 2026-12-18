<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

//Ambil data buku berdasarkan ID
$query = "SELECT * FROM buku WHERE id = $id";
$result = mysqli_query($conn, $query);
$buku = mysqli_fetch_assoc($result);

if (!$buku) {
    echo "Data buku tidak ditemukan!";
    exit;
}

//Proses UPDATE: Memperbarui edisi dan stok buku
if (isset($_POST['update'])) {
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $edisi   = mysqli_real_escape_string($conn, $_POST['edisi']);
    $stok    = (int) $_POST['stok'];

    $query_update = "UPDATE buku SET 
                        judul = '$judul', 
                        penulis = '$penulis', 
                        edisi = '$edisi', 
                        stok = '$stok' 
                     WHERE id = $id";

    if (mysqli_query($conn, $query_update)) {
        header("Location: index.php?status=sukses_update");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Update Data Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f6f9;
            color: #333;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #008080;
            border-bottom: 2px solid #008080;
            padding-bottom: 8px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 10px 16px;
            background-color: #f39c12;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        a {
            margin-left: 10px;
            color: #555;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Perbarui Edisi & Stok Buku</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']); ?>" required>
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" value="<?= htmlspecialchars($buku['penulis']); ?>" required>
            </div>
            <div class="form-group">
                <label>Edisi Buku (Ubah Edisi)</label>
                <input type="text" name="edisi" value="<?= htmlspecialchars($buku['edisi']); ?>" required>
            </div>
            <div class="form-group">
                <label>Jumlah Stok (Perbarui Stok)</label>
                <input type="number" name="stok" min="0" value="<?= $buku['stok']; ?>" required>
            </div>
            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="index.php">Batal</a>
        </form>
    </div>

</body>

</html>