
<?php
$jumlah = "";
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jumlah = $_POST["jumlah"] ?? "";

    if (filter_var($jumlah, FILTER_VALIDATE_INT) !== false
        && (int)$jumlah >= 0) {

        $jumlah = (int)$jumlah;

        if ($jumlah == 0) {
            $pesan = "Masukkan jumlah minimal 1.";
        } elseif ($jumlah <= 3) {
            $pesan = "Kunjungan Singkat";
        } else {
            $pesan = "Kunjungan Mendalam";
        }

    } else {
        $pesan = "Masukkan angka yang valid.";
    }
}

include "layout/header.php";
?>

<h2>Simulasi Kunjungan GNI</h2>

<form method="POST">
    <label>Jumlah koleksi yang ingin dikunjungi:</label>

    <input type="number" name="jumlah"
           min="0" step="1" required>

    <button type="submit">Periksa Status</button>
</form>

<?php if ($pesan != ""): ?>
    <p><strong>Hasil:</strong>
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<?php include "layout/footer.php"; ?>
