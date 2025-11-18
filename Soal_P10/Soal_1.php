<?php
// soal1.php
$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tahun = intval($_POST['tahun'] ?? 0);
    if ($tahun <= 0) {
        $result = "Masukkan tahun yang valid.";
    } else {
        // kondisi tahun kabisat: (kabisat jika divisible 400) atau (divisible 4 dan bukan divisible 100)
        if ( ($tahun % 400) == 0 || ( ($tahun % 4) == 0 && ($tahun % 100) != 0 ) ) {
            $result = "Tahun $tahun adalah TAHUN KABISAT.";
        } else {
            $result = "Tahun $tahun BUKAN tahun kabisat.";
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8">
<title>Soal 1 - Tahun Kabisat</title></head>
<body>
<h1>Cek Tahun Kabisat</h1>
<form method="post">
    <label>Masukkan tahun: <input type="number" name="tahun" required></label>
    <button type="submit">Cek</button>
</form>

<?php if($result !== ''): ?>
    <p><strong>Hasil:</strong> <?= htmlentities($result) ?></p>
<?php endif; ?>

</body>
</html>
