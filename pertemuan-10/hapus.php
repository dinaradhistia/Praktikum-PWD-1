<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $query_delete = "DELETE FROM buku WHERE id = $id";

    if (mysqli_query($conn, $query_delete)) {
        header("Location: index.php?status=sukses_hapus");
        exit;
    }
}

header("Location: index.php");
exit;
