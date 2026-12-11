
<?php
session_start();

// Akun pengelola
$usernameBenar = "admin";
$passwordBenar = "gni123";

$pesan = "";
$berhasil = false;

// Pesan setelah logout
if (isset($_GET["status"]) && $_GET["status"] === "logout") {
    $pesan = "Kamu berhasil logout dari akun pengelola.";
}

// Proses login
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === $usernameBenar && $password === $passwordBenar) {

        session_regenerate_id(true);

        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_username"] = $username;

        header("Location: koleksi.php");
        exit;

    } else {
        $pesan = "Username atau password salah.";
    }
}

// Periksa status login
if (
    isset($_SESSION["admin_logged_in"]) &&
    $_SESSION["admin_logged_in"] === true
) {
    $berhasil = true;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Pengelola | Galeri Nasional Indonesia</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    font-family: 'Inter', sans-serif;
    color: #51483f;

    display: flex;
    flex-direction: column;

    background:
        linear-gradient(
            rgba(35, 25, 18, 0.48),
            rgba(35, 25, 18, 0.48)
        ),
        url("background-gni.jpg");

    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}

/* NAVBAR */

header {
    background: rgba(255, 255, 255, 0.82);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    border-bottom: 1px solid rgba(189, 139, 22, 0.6);
}

.header-inner {
    max-width: 1200px;
    margin: auto;
    padding: 17px 30px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.logo {
    color: #704a31;
    font-size: 20px;
    font-weight: 700;
    text-decoration: none;
}

.logo span {
    color: #bd8b16;
}

nav {
    display: flex;
    flex-wrap: wrap;
    gap: 22px;
}

nav a {
    color: #302a25;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: 0.3s;
}

nav a:hover {
    color: #bd8b16;
}

/* AREA LOGIN */

.main-content {
    flex: 1;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 45px 20px;
}

.login-container {
    width: 100%;
    max-width: 465px;

    padding: 35px;

    background: rgba(255, 255, 255, 0.78);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    border: 1px solid rgba(255, 255, 255, 0.65);
    border-radius: 15px;

    box-shadow: 0 8px 25px rgba(0,0,0,0.18);
}

h1 {
    font-family: 'Playfair Display', serif;
    color: #704a31;
    font-size: 30px;
    text-align: center;
    margin-bottom: 12px;
}

.description {
    text-align: center;
    color: #665b51;
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 24px;
}

/* FORM */

label {
    display: block;
    margin-top: 17px;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 700;
    color: #51483f;
}

input {
    width: 100%;
    padding: 13px;

    border: 1px solid #d8d0c5;
    border-radius: 7px;

    font-family: inherit;
    font-size: 14px;

    background: rgba(255, 255, 255, 0.88);
}

input:focus {
    outline: none;
    border-color: #bd8b16;
    box-shadow: 0 0 0 2px rgba(189,139,22,0.12);
}

/* TOMBOL */

button,
.tombol {
    display: block;
    width: 100%;

    padding: 13px;
    margin-top: 23px;

    background: #91613e;
    color: white;

    border: none;
    border-radius: 7px;

    font-family: inherit;
    font-size: 14px;
    font-weight: 700;

    cursor: pointer;
    text-align: center;
    text-decoration: none;
    transition: 0.3s;
}

button:hover,
.tombol:hover {
    background: #704a31;
}

/* PESAN */

.pesan {
    margin-bottom: 18px;
    padding: 12px 14px;

    border-radius: 7px;

    background: rgba(220, 245, 225, 0.9);
    border: 1px solid #b7dfbf;

    color: #26733b;
    font-size: 13px;
    text-align: center;
}

.gagal {
    background: rgba(252, 229, 229, 0.9);
    border: 1px solid #e9bcbc;
    color: #a32626;
}

/* KEMBALI */

.kembali {
    display: block;
    margin-top: 20px;

    text-align: center;
    color: #91613e;

    font-size: 13px;
    text-decoration: none;
}

.kembali:hover {
    color: #bd8b16;
}

/* FOOTER */

footer {
    background: rgba(40, 30, 23, 0.88);

    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);

    color: white;
    text-align: center;

    padding: 19px;
    font-size: 12px;
}

/* RESPONSIVE */

@media (max-width: 600px) {

    .header-inner {
        flex-direction: column;
    }

    nav {
        justify-content: center;
        gap: 13px;
    }

    nav a {
        font-size: 12px;
    }

    .login-container {
        padding: 27px 22px;
    }

    h1 {
        font-size: 26px;
    }
}

</style>

</head>

<body>

<!-- HEADER -->

<header>

    <div class="header-inner">

        <a href="index.html" class="logo">
            GNI | <span>Galeri Nasional Indonesia</span>
        </a>

        <nav>
            <a href="index.html">Beranda</a>
            <a href="koleksi.php">Katalog Koleksi</a>
            <a href="layanan.html">Layanan</a>
            <a href="profile.html">Tentang Kami</a>
        </nav>

    </div>

</header>

<!-- LOGIN -->

<main class="main-content">

    <div class="login-container">

        <h1>
            <?= $berhasil ? "Pengelola GNI" : "Login Pengelola GNI" ?>
        </h1>

        <p class="description">
            <?php if ($berhasil): ?>
                Kamu sedang masuk sebagai pengelola Galeri Nasional Indonesia.
            <?php else: ?>
                Silakan masuk menggunakan akun pengelola
                untuk mengakses sistem Galeri Nasional Indonesia.
            <?php endif; ?>
        </p>

        <?php if ($pesan !== ""): ?>

            <div class="pesan <?= ($pesan === "Username atau password salah.") ? "gagal" : "" ?>">
                <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
            </div>

        <?php endif; ?>

        <?php if ($berhasil): ?>

            <a href="logout.php" class="tombol">
                Logout
            </a>

        <?php else: ?>

            <form method="POST" action="login.php" autocomplete="off">

                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    autocomplete="off"
                    required
                >

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="new-password"
                    required
                >

                <button type="submit">
                    Login
                </button>

            </form>

        <?php endif; ?>

        <a href="index.html" class="kembali">
            Kembali ke Beranda
        </a>

    </div>

</main>

<!-- FOOTER -->

<footer>
    © 2026 Galeri Nasional Indonesia.
    Seluruh hak cipta dilindungi.
</footer>

</body>
</html>
