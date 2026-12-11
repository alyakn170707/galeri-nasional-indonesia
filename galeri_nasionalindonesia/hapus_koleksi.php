
<?php
session_start();

// Memeriksa hak akses admin
if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

include 'service/database.php';

// Memeriksa ID koleksi
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: koleksi.php");
    exit;
}

$id = (int) $_GET['id'];

// Menghapus data koleksi
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM koleksi WHERE id_koleksi = ?"
);

if (!$stmt) {
    die("Terjadi kesalahan pada database.");
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: koleksi.php?status=hapus_berhasil");
    exit;
} else {
    echo "Gagal menghapus data koleksi.";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
