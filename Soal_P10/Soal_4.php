<?php
// soal4.php
$bulan = date('n'); // 1..12
$tahun = date('Y');
switch ($bulan) {
    case 1: $nama = 'Januari'; $hari = 31; break;
    case 2:
        $nama = 'Februari';
        // cek kabisat: date('L') = 1 jika leap year
        $hari = (date('L', strtotime("$tahun-01-01")) == 1) ? 29 : 28;
        break;
    case 3: $nama = 'Maret'; $hari = 31; break;
    case 4: $nama = 'April'; $hari = 30; break;
    case 5: $nama = 'Mei'; $hari = 31; break;
    case 6: $nama = 'Juni'; $hari = 30; break;
    case 7: $nama = 'Juli'; $hari = 31; break;
    case 8: $nama = 'Agustus'; $hari = 31; break;
    case 9: $nama = 'September'; $hari = 30; break;
    case 10: $nama = 'Oktober'; $hari = 31; break;
    case 11: $nama = 'November'; $hari = 30; break;
    case 12: $nama = 'Desember'; $hari = 31; break;
    default: $nama = 'Tidak diketahui'; $hari = 0; break;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Soal 4 - Hari per Bulan</title></head>
<body>
<h1>Jumlah Hari pada Bulan Saat Ini</h1>
<p>Bulan sekarang: <strong><?= $nama ?> <?= $tahun ?></strong></p>
<p>Jumlah hari: <strong><?= $hari ?></strong></p>

<!--
Jika ingin membaca bulan lain, bisa tambahkan form sederhana:
<form method="get"><input type="number" name="bulan" min="1" max="12"><button>Check</button></form>
-->
</body>
</html>
