
<?php
session_start();
require_once "service/database.php";

// Memeriksa status login admin
$isAdmin = isset($_SESSION["admin_logged_in"]) &&
           $_SESSION["admin_logged_in"] === true;

// Mengambil kata kunci pencarian
$keyword = trim($_GET["q"] ?? "");

// Query data koleksi
$sql = "SELECT
            koleksi.id_koleksi,
            koleksi.nomor_inventaris,
            koleksi.judul_koleksi,
            koleksi.tahun_perolehan,
            koleksi.kategori_koleksi,
            koleksi.foto,
            koleksi.deskripsi,
            kategori.nama_kategori
        FROM koleksi
        LEFT JOIN kategori
        ON koleksi.id_kategori = kategori.id_kategori";

if ($keyword !== "") {
    $sql .= " WHERE
                koleksi.nomor_inventaris LIKE ?
                OR koleksi.judul_koleksi LIKE ?
                OR CAST(koleksi.tahun_perolehan AS CHAR) LIKE ?
                OR kategori.nama_kategori LIKE ?
                OR koleksi.kategori_koleksi LIKE ?
                OR koleksi.deskripsi LIKE ?";
}

$sql .= " ORDER BY koleksi.id_koleksi ASC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Terjadi kesalahan dalam mengambil data koleksi.");
}

if ($keyword !== "") {
    $search = "%" . $keyword . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $search,
        $search,
        $search,
        $search,
        $search,
        $search
    );
}

mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

$status = $_GET["status"] ?? "";

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Katalog Koleksi | Galeri Nasional Indonesia</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>

:root {
    --gold: #bd8b16;
    --brown: #704a31;
    --brown-light: #91613e;
    --text: #51483f;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: 'Inter', sans-serif;
    color: var(--text);
    line-height: 1.7;

    background:
        linear-gradient(
            rgba(35, 25, 18, 0.50),
            rgba(35, 25, 18, 0.50)
        ),
        url("background-gni.jpg");

    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}

/* NAVBAR */

.navbar {
    background: rgba(255, 255, 255, 0.82);

    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);

    border-bottom: 1px solid rgba(196, 147, 0, 0.65);

    position: sticky;
    top: 0;
    z-index: 100;
}

.nav-container {
    max-width: 1450px;
    margin: auto;
    padding: 18px 35px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    flex-wrap: wrap;
}

.logo {
    color: var(--brown);
    font-size: 20px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}

.logo span {
    color: var(--gold);
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 23px;
    flex-wrap: wrap;
}

.nav-menu a {
    color: #302a25;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s;
}

.nav-menu a:hover,
.nav-menu a.active {
    color: var(--gold);
}

/* JUDUL HALAMAN */

.page-header {
    text-align: center;
    padding: 65px 20px 35px;
}

.page-header .eyebrow {
    color: #f0d28b;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.page-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    color: white;
    margin-bottom: 10px;
    text-shadow: 0 2px 8px rgba(0,0,0,0.35);
}

.page-header p {
    color: #f5eee5;
    font-size: 14px;
}

/* CONTAINER */

.container {
    max-width: 1120px;
    margin: auto;
    padding: 0 25px 65px;
}

/* PESAN STATUS */

.alert {
    padding: 13px 18px;
    margin-bottom: 20px;
    border-radius: 8px;
    font-size: 14px;
}

.alert.success {
    background: rgba(220, 245, 225, 0.90);
    color: #26733b;
    border: 1px solid #b7dfbf;
}

.alert.error {
    background: rgba(252, 229, 229, 0.90);
    color: #a32626;
    border: 1px solid #e9bcbc;
}

/* PENCARIAN DAN TOMBOL TAMBAH */

.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 28px;
}

.search-form {
    display: flex;
    gap: 8px;
    flex: 1;
    max-width: 650px;
}

.search-form input {
    flex: 1;
    min-width: 0;
    padding: 12px 14px;

    border: 1px solid rgba(255,255,255,0.6);
    border-radius: 8px;

    background: rgba(255,255,255,0.78);

    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);

    font-family: inherit;
    font-size: 13px;
    outline: none;
}

.search-form input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 2px rgba(189,139,22,0.15);
}

.btn {
    display: inline-block;
    padding: 11px 19px;
    border: none;
    border-radius: 7px;

    background: var(--brown-light);
    color: white;

    text-decoration: none;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;

    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: var(--gold);
    transform: translateY(-2px);
}

.btn-add {
    white-space: nowrap;
}

/* GRID KOLEKSI */

.collection-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

/* KARTU KOLEKSI TRANSPARAN */

.collection-card {
    display: flex;
    flex-direction: column;
    overflow: hidden;

    background: rgba(255, 255, 255, 0.68);

    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);

    border: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 14px;

    box-shadow: 0 8px 22px rgba(0,0,0,0.14);

    transition: 0.3s;
}

.collection-card:hover {
    background: rgba(255, 255, 255, 0.76);
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.18);
}

/* FOTO KOLEKSI */

.collection-image {
    width: 100%;
    height: 225px;
    overflow: hidden;
    background: rgba(225, 218, 208, 0.75);
}

.collection-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: 0.4s;
}

.collection-card:hover .collection-image img {
    transform: scale(1.04);
}

/* ISI KARTU */

.collection-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.collection-content h3 {
    font-family: 'Playfair Display', serif;
    color: var(--brown);
    font-size: 20px;
    line-height: 1.4;
    margin-bottom: 15px;
}

.collection-content p {
    color: #51483f;
    font-size: 13px;
    margin-bottom: 12px;
}

.collection-content .inventory {
    color: #93613e;
    font-weight: 700;
}

.collection-content .description {
    line-height: 1.6;
    margin-top: 2px;
    margin-bottom: 18px;
}

/* TOMBOL ADMIN */

.admin-actions {
    display: flex;
    gap: 10px;
    margin-top: auto;
}

.btn-edit,
.btn-delete {
    flex: 1;
    text-align: center;
    padding: 9px 10px;
    border-radius: 6px;

    color: white;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;

    transition: 0.3s;
}

.btn-edit {
    background: #91613e;
}

.btn-edit:hover {
    background: #704a31;
}

.btn-delete {
    background: #b34242;
}

.btn-delete:hover {
    background: #922e2e;
}

/* KETERANGAN PENCARIAN */

.result-info {
    color: white;
    font-size: 13px;
    margin-bottom: 18px;
    text-shadow: 0 1px 5px rgba(0,0,0,0.5);
}

/* DATA KOSONG */

.empty-state {
    grid-column: 1 / -1;

    background: rgba(255,255,255,0.75);

    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);

    border: 1px solid rgba(255,255,255,0.55);
    border-radius: 13px;

    padding: 45px 20px;
    text-align: center;
}

.empty-state h3 {
    font-family: 'Playfair Display', serif;
    color: var(--brown);
    font-size: 23px;
    margin-bottom: 10px;
}

.empty-state p {
    color: #665b51;
    font-size: 14px;
}

.empty-state a {
    display: inline-block;
    margin-top: 15px;
    color: var(--brown-light);
    text-decoration: none;
    font-weight: 700;
}

/* FOOTER */

footer {
    background: rgba(40, 30, 23, 0.88);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    color: #eee5da;
    text-align: center;
    padding: 30px 20px;
}

.footer-links {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 25px;
    margin-bottom: 15px;
}

.footer-links a {
    color: #eee5da;
    text-decoration: none;
    font-size: 13px;
}

.footer-links a:hover {
    color: #e9c46a;
}

.copyright {
    color: #c5b9aa;
    font-size: 12px;
}

/* RESPONSIVE */

@media (max-width: 950px) {

    .collection-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .nav-container {
        justify-content: center;
    }
}

@media (max-width: 600px) {

    .nav-container {
        padding: 16px 20px;
    }

    .nav-menu {
        justify-content: center;
        gap: 13px;
    }

    .nav-menu a {
        font-size: 12px;
    }

    .page-header h1 {
        font-size: 32px;
    }

    .collection-grid {
        grid-template-columns: 1fr;
    }

    .toolbar {
        align-items: stretch;
    }

    .search-form {
        max-width: none;
    }

    .btn-add {
        text-align: center;
    }

    .collection-image {
        height: 240px;
    }
}

</style>

</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <div class="nav-container">

        <a href="index.html" class="logo">
            GNI | <span>Galeri Nasional Indonesia</span>
        </a>

        <nav class="nav-menu">
            <a href="index.html">Beranda</a>
            <a href="koleksi.php" class="active">Katalog Koleksi</a>
            <a href="index.html#pameran">Pameran</a>
            <a href="layanan.html">Layanan</a>
            <a href="profile.html">Tentang Kami</a>

            <?php if ($isAdmin): ?>
                <a href="logout.php">Logout Admin</a>
            <?php else: ?>
                <a href="login.php">Login Pengelola</a>
            <?php endif; ?>
        </nav>

    </div>

</header>

<!-- JUDUL HALAMAN -->

<section class="page-header">

    <div class="eyebrow">GALERI DIGITAL GNI</div>

    <h1>Katalog Koleksi Seni</h1>

    <p>
        Jelajahi berbagai karya seni dan warisan budaya
        Galeri Nasional Indonesia.
    </p>

</section>

<!-- DAFTAR KOLEKSI -->

<main class="container">

    <!-- PESAN STATUS -->

    <?php if ($status === "hapus_berhasil"): ?>

        <div class="alert success">
            Koleksi berhasil dihapus.
        </div>

    <?php elseif ($status === "tambah"): ?>

        <div class="alert success">
            Koleksi berhasil ditambahkan.
        </div>

    <?php elseif ($status === "edit_berhasil"): ?>

        <div class="alert success">
            Koleksi berhasil diperbarui.
        </div>

    <?php endif; ?>

    <!-- PENCARIAN DAN TAMBAH -->

    <div class="toolbar">

        <form action="koleksi.php" method="GET" class="search-form">

            <input
                type="text"
                name="q"
                placeholder="Cari judul, inventaris, tahun, atau kategori..."
                value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit" class="btn">
                Cari
            </button>

        </form>

        <?php if ($isAdmin): ?>

            <a href="tambah_koleksi.php" class="btn btn-add">
                + Tambah Koleksi
            </a>

        <?php endif; ?>

    </div>

    <?php if ($keyword !== ""): ?>

        <div class="result-info">
            Hasil pencarian untuk:
            <strong><?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?></strong>
        </div>

    <?php endif; ?>

    <!-- GRID KOLEKSI -->

    <div class="collection-grid">

        <?php if (mysqli_num_rows($query) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($query)): ?>

                <?php
                    $foto = trim($row["foto"] ?? "");

                    $judul = htmlspecialchars(
                        $row["judul_koleksi"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    );

                    $nomor = htmlspecialchars(
                        $row["nomor_inventaris"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    );

                    $tahun = htmlspecialchars(
                        $row["tahun_perolehan"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    );

                    $kategori = htmlspecialchars(
                        $row["nama_kategori"] ??
                        $row["kategori_koleksi"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    );

                    $deskripsi = htmlspecialchars(
                        $row["deskripsi"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    );
                ?>

                <article class="collection-card">

                    <!-- FOTO -->

                    <?php if ($foto !== ""): ?>

                        <div class="collection-image">

                            <img
                                src="<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= $judul ?>"
                                loading="lazy"
                                onerror="this.style.display='none'; this.parentElement.style.background='rgba(225,218,208,0.8)'"
                            >

                        </div>

                    <?php else: ?>

                        <div class="collection-image"></div>

                    <?php endif; ?>

                    <!-- INFORMASI KOLEKSI -->

                    <div class="collection-content">

                        <h3><?= $judul ?></h3>

                        <p class="inventory">
                            Nomor Inventaris: <?= $nomor ?>
                        </p>

                        <p>
                            Tahun Perolehan: <?= $tahun ?>
                        </p>

                        <p>
                            Kategori: <?= $kategori ?>
                        </p>

                        <p class="description">
                            <?= $deskripsi ?>
                        </p>

                        <!-- TOMBOL ADMIN -->

                        <?php if ($isAdmin): ?>

                            <div class="admin-actions">

                                <a
                                    href="edit_koleksi.php?id=<?= (int)$row['id_koleksi'] ?>"
                                    class="btn-edit"
                                >
                                    Edit
                                </a>

                                <a
                                    href="hapus_koleksi.php?id=<?= (int)$row['id_koleksi'] ?>"
                                    class="btn-delete"
                                    onclick="return confirm('Apakah kamu yakin ingin menghapus koleksi ini?')"
                                >
                                    Hapus
                                </a>

                            </div>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty-state">

                <h3>Koleksi Tidak Ditemukan</h3>

                <p>
                    Maaf, koleksi yang kamu cari belum tersedia.
                    Silakan coba kata kunci lainnya.
                </p>

                <a href="koleksi.php">
                    Tampilkan Semua Koleksi
                </a>

            </div>

        <?php endif; ?>

    </div>

</main>

<!-- FOOTER -->

<footer>

    <div class="footer-links">

        <a href="index.html">Beranda</a>
        <a href="koleksi.php">Katalog Koleksi</a>
        <a href="profile.html">Tentang Kami</a>
        <a href="layanan.html">Layanan</a>

    </div>

    <p class="copyright">
        &copy; 2026 Galeri Nasional Indonesia.
        Seluruh hak cipta dilindungi.
    </p>

</footer>

<?php
mysqli_stmt_close($stmt);
?>

</body>
</html>
