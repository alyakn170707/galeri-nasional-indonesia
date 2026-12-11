
<?php
session_start();

// Memeriksa hak akses admin
if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

include 'service/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: koleksi.php");
    exit;
}

$id = (int) $_GET['id'];
$error = "";

// Mengambil data koleksi
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM koleksi WHERE id_koleksi = ?"
);

if (!$stmt) {
    die("Terjadi kesalahan pada database.");
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    die("Data koleksi tidak ditemukan.");
}

// Memproses perubahan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nomor = trim($_POST['nomor_inventaris'] ?? '');
    $judul = trim($_POST['judul_koleksi'] ?? '');
    $tahun = trim($_POST['tahun_perolehan'] ?? '');
    $kategori = trim($_POST['kategori_koleksi'] ?? '');

    if ($nomor === '' || $judul === '' ||
        $tahun === '' || $kategori === '') {

        $error = "Semua kolom wajib diisi.";

    } elseif (!ctype_digit($tahun) || (int)$tahun < 1) {

        $error = "Tahun perolehan harus berupa angka.";

    } elseif (!in_array($kategori, ['Lukisan', 'Patung', 'Grafis'], true)) {

        $error = "Kategori koleksi tidak valid.";

    } else {

        $tahunInt = (int)$tahun;

        $sql = "UPDATE koleksi
                SET nomor_inventaris = ?,
                    judul_koleksi = ?,
                    tahun_perolehan = ?,
                    kategori_koleksi = ?
                WHERE id_koleksi = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssisi",
                $nomor,
                $judul,
                $tahunInt,
                $kategori,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: koleksi.php?status=edit");
                exit;
            } else {
                $error = "Gagal memperbarui data koleksi.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $error = "Terjadi kesalahan pada database.";
        }
    }

    $data['nomor_inventaris'] = $nomor;
    $data['judul_koleksi'] = $judul;
    $data['tahun_perolehan'] = $tahun;
    $data['kategori_koleksi'] = $kategori;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Koleksi | Galeri Nasional Indonesia</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f4f4f6;
    color: #292929;
}

header {
    background: white;
    padding: 18px 5%;
    border-bottom: 3px solid #bd9000;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.logo {
    color: #b88900;
    font-size: 21px;
    font-weight: bold;
    text-decoration: none;
}

nav {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

nav a {
    text-decoration: none;
    color: #292929;
    font-weight: bold;
}

.container {
    max-width: 750px;
    margin: 55px auto;
    padding: 35px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

h1 {
    color: #80552f;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input, select {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

button, .back-button {
    padding: 13px 22px;
    border: none;
    border-radius: 6px;
    background: #91613c;
    color: white;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.back-button {
    background: #eee2d5;
    color: #80552f;
    margin-left: 8px;
}

.error {
    background: #fce4e4;
    color: #a52a2a;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
}

footer {
    text-align: center;
    padding: 25px;
    background: #252525;
    color: white;
}

@media(max-width: 600px) {
    header {
        flex-direction: column;
    }

    .container {
        margin: 25px 15px;
        padding: 25px;
    }
}
</style>
</head>

<body>

<header>
    <a href="index.html" class="logo">
        GNI | Galeri Nasional Indonesia
    </a>

    <nav>
        <a href="index.html">Beranda</a>
        <a href="koleksi.php">Katalog Koleksi</a>
        <a href="index.html#pameran">Pameran</a>
        <a href="layanan.html">Layanan</a>
        <a href="profile.html">Tentang Kami</a>
    </nav>
</header>

<div class="container">

    <h1>Edit Data Koleksi</h1>

    <p>Perbarui informasi koleksi Galeri Nasional Indonesia.</p>

    <?php if ($error !== ''): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Nomor Inventaris</label>
            <input type="text" name="nomor_inventaris"
                value="<?php echo htmlspecialchars($data['nomor_inventaris']); ?>"
                required>
        </div>

        <div class="form-group">
            <label>Judul Koleksi</label>
            <input type="text" name="judul_koleksi"
                value="<?php echo htmlspecialchars($data['judul_koleksi']); ?>"
                required>
        </div>

        <div class="form-group">
            <label>Tahun Perolehan</label>
            <input type="number" name="tahun_perolehan"
                value="<?php echo htmlspecialchars($data['tahun_perolehan']); ?>"
                required>
        </div>

        <div class="form-group">
            <label>Kategori Koleksi</label>

            <select name="kategori_koleksi" required>
                <option value="Lukisan"
                    <?php if ($data['kategori_koleksi'] == 'Lukisan') echo 'selected'; ?>>
                    Lukisan
                </option>

                <option value="Patung"
                    <?php if ($data['kategori_koleksi'] == 'Patung') echo 'selected'; ?>>
                    Patung
                </option>

                <option value="Grafis"
                    <?php if ($data['kategori_koleksi'] == 'Grafis') echo 'selected'; ?>>
                    Grafis
                </option>
            </select>
        </div>

        <button type="submit">Simpan Perubahan</button>

        <a href="koleksi.php" class="back-button">
            Kembali ke Katalog
        </a>

    </form>

</div>

<footer>
    &copy; 2026 Galeri Nasional Indonesia.
    Seluruh hak cipta dilindungi.
</footer>

</body>
</html>
