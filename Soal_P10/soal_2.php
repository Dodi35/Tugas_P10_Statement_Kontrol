<?php
// soal2.php
$output = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jam = floatval($_POST['jam'] ?? 0);
    if ($jam < 0) {
        $output = "Masukkan jumlah jam yang valid.";
    } else {
        $upah_reg = 2000;
        $upah_lembur = 3000;
        $normal_hours = min($jam, 48);
        $overtime_hours = max(0, $jam - 48);
        $gaji_normal = $normal_hours * $upah_reg;
        $gaji_lembur = $overtime_hours * $upah_lembur;
        $total = $gaji_normal + $gaji_lembur;
        $output = "Jam kerja: $jam jam<br>";
        $output .= "Jam normal: $normal_hours jam × Rp " . number_format($upah_reg,0,',','.') . " = Rp " . number_format($gaji_normal,0,',','.') . "<br>";
        $output .= "Jam lembur: $overtime_hours jam × Rp " . number_format($upah_lembur,0,',','.') . " = Rp " . number_format($gaji_lembur,0,',','.') . "<br>";
        $output .= "<strong>Total upah diterima: Rp " . number_format($total,0,',','.') . "</strong>";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Soal 2 - Upah Karyawan</title></head>
<body>
<h1>Hitung Upah Mingguan</h1>
<form method="post">
    <label>Jumlah jam kerja per minggu: <input type="number" step="0.5" name="jam" required></label>
    <button type="submit">Hitung</button>
</form>

<?php if($output !== ''): ?>
    <div style="margin-top:10px;">
        <?= $output ?>
    </div>
<?php endif; ?>

</body>
</html>
