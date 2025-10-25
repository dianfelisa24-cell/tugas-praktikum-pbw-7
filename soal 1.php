<?php
// Menetapkan saldo awal tabungan sebesar Rp. 1.000.000
$saldoAwal = 1000000;

// Menetapkan bunga per bulan sebesar 0.25% (ditulis dalam bentuk desimal = 0.0025)
$bunga = 0.0025;

// Lama menabung adalah 11 bulan
$bulan = 11;

// Menghitung saldo akhir dengan rumus bunga majemuk (saldoAwal × (1 + bunga)^bulan)
// Fungsi pow() digunakan untuk menghitung pangkat
$saldoAkhir = $saldoAwal * pow(1 + $bunga, $bulan);

// Menampilkan hasil akhir dengan format rupiah dan pembulatan
echo "Saldo akhir setelah " . $bulan . " bulan adalah : Rp. " . number_format(round($saldoAkhir), 0, ',', '.') . "-";
?>
