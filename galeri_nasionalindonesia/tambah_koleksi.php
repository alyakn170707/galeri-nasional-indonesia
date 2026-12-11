
<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

require_once "service/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nomor = trim($_POST["nomor_inventaris"] ?? "");
    $judul = trim($_POST["judul_koleksi"] ?? "");
    $tahun = trim($_POST["tahun_perolehan"] ?? "");
    $kategori = trim($_POST["kategori_koleksi"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    if ($nomor === "" || $judul === "" || $tahun === "" ||
        $kategori === "" || $deskripsi === "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (!ctype_digit($tahun) || (int)$tahun < 1) {
        $error = "Tahun perolehan harus berupa angka.";
    } elseif (!isset($_FILES["foto"]) || $_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
        $error = "Silakan pilih foto koleksi terlebih dahulu.";
    } else {
        $file = $_FILES["foto"];
        $maxSize = 5 * 1024 * 1024;

        $allowedTypes = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($fileInfo, $file["tmp_name"]);
        finfo_close($fileInfo);

        if ($file["size"] > $maxSize) {
            $error = "Ukuran foto maksimal 5 MB.";
        } elseif (!isset($allowedTypes[$mimeType])) {
            $error = "Format foto harus JPG, PNG, atau WEBP.";
        } else {
            $folder = __DIR__ . "/images/";

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaFoto = uniqid("koleksi_", true) . "." . $allowedTypes[$mimeType];
            $tujuan = $folder . $namaFoto;
            $pathFoto = "images/" . $namaFoto;

            if (move_uploaded_file($file["tmp_name"], $tujuan)) {
                $sql = "INSERT INTO koleksi
                    (nomor_inventaris, judul_koleksi, tahun_perolehan,
                    kategori_koleksi, foto, deskripsi)
                    VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                if ($stmt) {
                    $tahunInt = (int)$tahun;

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssisss",
                        $nomor,
                        $judul,
                        $tahunInt,
                        $kategori,
                        $pathFoto,
                        $deskripsi
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        mysqli_stmt_close($stmt);
                        header("Location: koleksi.php?status=tambah");
                        exit;
                    } else {
                        $error = "Gagal menyimpan data. Pastikan nomor inventaris belum digunakan.";
                        unlink($tujuan);
                    }

                    mysqli_stmt_close($stmt);
                } else {
                    $error = "Terjadi kesalahan pada database.";
                    unlink($tujuan);
                }
            } else {
                $error = "Foto gagal diunggah.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Koleksi | Galeri Nasional Indonesia</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f1e9;
    color: #493a30;
}

header {
    background: #fff;
    padding: 22px 8%;
    border-bottom: 2px solid #c49300;
}

header a {
    text-decoration: none;
    color: #bd8b00;
    font-weight: bold;
    font-size: 21px;
}

.container {
    max-width: 700px;
    margin: 45px auto;
    padding: 35px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

h1 {
    font-family: Georgia, serif;
    color: #704a30;
    text-align: center;
    margin-top: 0;
}

.description {
    text-align: center;
    color: #777;
    margin-bottom: 30px;
}

label {
    display: block;
    font-weight: bold;
    margin: 17px 0 8px;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #d8d0c5;
    border-radius: 7px;
    font-size: 14px;
    font-family: Arial, sans-serif;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

/* Bagian upload foto */
.upload-area {
    border: 2px dashed #c9ad8d;
    border-radius: 10px;
    padding: 22px;
    text-align: center;
    background: #faf8f4;
}

.upload-button {
    display: inline-block;
    padding: 12px 22px;
    background: #90613e;
    color: white;
    border-radius: 7px;
    cursor: pointer;
    font-weight: bold;
    margin: 0;
    transition: 0.2s;
}

.upload-button:hover {
    background: #704a30;
}

#foto {
    display: none;
}

#nama-file {
    display: block;
    margin-top: 12px;
    color: #777;
    font-size: 13px;
    overflow-wrap: anywhere;
}

#preview {
    display: none;
    max-width: 100%;
    max-height: 280px;
    object-fit: contain;
    margin: 18px auto 0;
    border-radius: 9px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
}

button[type="submit"] {
    width: 100%;
    margin-top: 25px;
    padding: 14px;
    background: #90613e;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 15px;
    cursor: pointer;
}

button[type="submit"]:hover {
    background: #704a30;
}

.back {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #90613e;
    text-decoration: none;
}

.error {
    background: #fce5e5;
    color: #a32626;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 20px;
}

@media (max-width: 600px) {
    .container {
        margin: 20px;
        padding: 24px;
    }
}
</style>
</head>

<body>

<header>
    <a href="index.html">GNI | Galeri Nasional Indonesia</a>
</header>

<div class="container">

    <h1>Tambah Koleksi</h1>

    <p class="description">
        Masukkan informasi dan foto koleksi karya seni.
    </p>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nomor Inventaris</label>
        <input type="text" name="nomor_inventaris"
               placeholder="Contoh: GNI-017" required>

        <label>Judul Koleksi</label>
        <input type="text" name="judul_koleksi"
               placeholder="Masukkan judul karya seni" required>

        <label>Tahun Perolehan</label>
        <input type="number" name="tahun_perolehan"
               placeholder="Contoh: 2025" min="1" required>

        <label>Kategori Koleksi</label>
        <select name="kategori_koleksi" required>
            <option value="">Pilih kategori</option>
            <option value="Lukisan">Lukisan</option>
            <option value="Patung">Patung</option>
            <option value="Grafis">Grafis</option>
        </select>

        <label>Foto Koleksi</label>

        <div class="upload-area">
            <label for="foto" class="upload-button">
                Pilih Foto Koleksi
            </label>

            <input type="file" id="foto" name="foto"
                   accept="image/jpeg,image/png,image/webp" required>

            <span id="nama-file">Belum ada foto yang dipilih</span>

            <img id="preview" alt="Pratinjau foto koleksi">
        </div>

        <label>Deskripsi Koleksi</label>
        <textarea name="deskripsi"
                  placeholder="Jelaskan bentuk, bahan, warna, dan makna karya seni..."
                  required></textarea>

        <button type="submit">Simpan Koleksi</button>

    </form>

    <a href="koleksi.php" class="back">Kembali ke Katalog</a>

</div>

<script>
const inputFoto = document.getElementById("foto");
const namaFile = document.getElementById("nama-file");
const preview = document.getElementById("preview");

inputFoto.addEventListener("change", function() {
    const file = this.files[0];

    if (!file) {
        namaFile.textContent = "Belum ada foto yang dipilih";
        preview.style.display = "none";
        preview.removeAttribute("src");
        return;
    }

    const tipeDiizinkan = [
        "image/jpeg",
        "image/png",
        "image/webp"
    ];

    if (!tipeDiizinkan.includes(file.type) || file.size > 5 * 1024 * 1024) {
        alert("Pilih foto JPG, PNG, atau WEBP dengan ukuran maksimal 5 MB.");
        this.value = "";
        namaFile.textContent = "Belum ada foto yang dipilih";
        preview.style.display = "none";
        preview.removeAttribute("src");
        return;
    }

    namaFile.textContent = file.name;

    const reader = new FileReader();

    reader.onload = function(event) {
        preview.src = event.target.result;
        preview.style.display = "block";
    };

    reader.readAsDataURL(file);
});
</script>

</body>
</html>
