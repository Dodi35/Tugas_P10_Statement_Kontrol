<?php
// soal3.php
$output = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jam = floatval($_POST['jam'] ?? 0);
    $gol = $_POST['golongan'] ?? '';
    $rates = [
        'A' => 4000,
        'B' => 5000,
        'C' => 6000,
        'D' => 7500
    ];
    if ($jam < 0 || !isset($rates[$gol])) {
        $output = "Masukkan data yang valid.";
    } else {
        $upah_reg = $rates[$gol];
        $upah_lembur = 3000;
        $normal_hours = min($jam, 48);
        $overtime_hours = max(0, $jam - 48);
        $gaji_normal = $normal_hours * $upah_reg;
        $gaji_lembur = $overtime_hours * $upah_lembur;
        $total = $gaji_normal + $gaji_lembur;
        $output = "Golongan: $gol<br>";
        $output .= "Upah per jam normal: Rp " . number_format($upah_reg,0,',','.') . "<br>";
        $output .= "Jam kerja: $jam jam (normal $normal_hours jam, lembur $overtime_hours jam)<br>";
        $output .= "Gaji normal: Rp " . number_format($gaji_normal,0,',','.') . "<br>";
        $output .= "Gaji lembur: Rp " . number_format($gaji_lembur,0,',','.') . "<br>";
        $output .= "<strong>Total upah: Rp " . number_format($total,0,',','.') . "</strong>";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Soal 3 - Upah per Golongan</title></head>
<body>
<h1>Upah per Golongan</h1>
<form method="post">
    <label>Jumlah jam kerja per minggu: <input type="number" step="0.5" name="jam" required></label><br><br>
    <label>Golongan:
        <select name="golongan" required>
            <option value="">--Pilih--</option>
            <option value="A">A (Rp 4.000/jam)</option>
            <option value="B">B (Rp 5.000/jam)</option>
            <option value="C">C (Rp 6.000/jam)</option>
            <option value="D">D (Rp 7.500/jam)</option>
        </select>
    </label><br><br>
    <button type="submit">Hitung</button>
</form>

<?php if($output !== ''): ?>
    <div style="margin-top:10px;">
        <?= $output ?>
    </div>
<?php endif; ?>

</body>
</html>
