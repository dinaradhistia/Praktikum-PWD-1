<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

//Proses CREATE: Menambahkan buku baru
if (isset($_POST['tambah'])) {
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $edisi   = mysqli_real_escape_string($conn, $_POST['edisi']);
    $stok    = (int) $_POST['stok'];

    $query_insert = "INSERT INTO buku (judul, penulis, edisi, stok) VALUES ('$judul', '$penulis', '$edisi', '$stok')";
    if (mysqli_query($conn, $query_insert)) {
        header("Location: index.php?status=sukses_tambah");
        exit;
    }
}

//Proses READ: Mengambil semua data buku
$query_read = "SELECT * FROM buku ORDER BY id DESC";
$result = mysqli_query($conn, $query_read);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Perpustakaan - CRUD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f6f9;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        h2 {
            border-bottom: 2px solid #008080;
            padding-bottom: 10px;
            color: #008080;
        }

        .form-group {
            margin-bottom: 12px;
        }

        label {
            display: inline-block;
            width: 130px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"] {
            padding: 8px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 9px 16px;
            background-color: #008080;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #006666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #008080;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .btn-edit {
            background-color: #f39c12;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
        }

        .btn-hapus {
            background-color: #e74c3c;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
        }

        .alert {
            padding: 10px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Perpustakaan Digital (CRUD)</h2>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <span>Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>!</span>
            <a href="logout.php" style="background-color: #e74c3c; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 13px;">Logout</a>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <div class="alert">
                <?php
                if ($_GET['status'] == 'sukses_tambah') echo "Buku baru berhasil ditambahkan!";
                elseif ($_GET['status'] == 'sukses_update') echo "Data edisi/stok buku berhasil diperbarui!";
                elseif ($_GET['status'] == 'sukses_hapus') echo "Data buku berhasil dihapus!";
                ?>
            </div>
        <?php endif; ?>

        <!-- Form create -->
        <h3>Tambah Buku Baru</h3>
        <form action="" method="POST">
            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" required placeholder="Contoh: Dune">
            </div>
            <div class="form-group">
                <label for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis" required placeholder="Nama penulis">
            </div>
            <div class="form-group">
                <label for="edisi">Edisi Buku</label>
                <input type="text" id="edisi" name="edisi" required placeholder="Contoh: Edisi ke-1">
            </div>
            <div class="form-group">
                <label for="stok">Jumlah Stok</label>
                <input type="number" id="stok" name="stok" min="0" required placeholder="0">
            </div>
            <button type="submit" name="tambah">+ Tambah Buku</button>
        </form>

        <hr style="margin: 25px 0;">

        <!-- Tabel read -->
        <h3>Daftar Koleksi Buku</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Edisi</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['judul']); ?></td>
                            <td><?= htmlspecialchars($row['penulis']); ?></td>
                            <td><?= htmlspecialchars($row['edisi']); ?></td>
                            <td><?= $row['stok']; ?> eksemplar</td>
                            <td>
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit (Edisi/Stok)</a>
                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus buku ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php
                    endwhile;
                else:
                    ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">Belum ada data buku.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>

</html>