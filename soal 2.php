<?php
// Menetapkan jumlah total uang yang akan diambil
$jumlahUang = 1575250;

// Menghitung jumlah pecahan Rp. 100.000 yang bisa diambil
// intdiv() digunakan untuk membagi dan mengambil hasil bagi bulat
$a = intdiv($jumlahUang, 100000);
// Mengambil sisa uang setelah dikurangi pecahan 100.000
$jumlahUang = $jumlahUang % 100000;

// Menghitung jumlah pecahan Rp. 50.000
$b = intdiv($jumlahUang, 50000);
$jumlahUang = $jumlahUang % 50000;

// Menghitung jumlah pecahan Rp. 20.000
$c = intdiv($jumlahUang, 20000);
$jumlahUang = $jumlahUang % 20000;

// Menghitung jumlah pecahan Rp. 5.000
$d = intdiv($jumlahUang, 5000);
$jumlahUang = $jumlahUang % 5000;

// Menghitung jumlah pecahan Rp. 100
$e = intdiv($jumlahUang, 100);
$jumlahUang = $jumlahUang % 100;

// Menghitung jumlah pecahan Rp. 50
$f = intdiv($jumlahUang, 50);
$jumlahUang = $jumlahUang % 50;

// Menampilkan hasil jumlah masing-masing pecahan uang
echo "Jumlah Rp.100.000 : " . $a . "<br />";
echo "Jumlah Rp.50.000  : " . $b . "<br />";
echo "Jumlah Rp.20.000  : " . $c . "<br />";
echo "Jumlah Rp.5.000   : " . $d . "<br />";
echo "Jumlah Rp.100     : " . $e . "<br />";
echo "Jumlah Rp.50      : " . $f . "<br />";
?>
