<?php
$teks = $_POST['teks'];
$jumlah = strlen($teks);

echo "<h2>Hasil Perhitungan Jumlah Karakter</h2>";
echo "Kalimat yang Anda masukkan: <b>$teks</b><br>";
echo "Jumlah karakter dalam kalimat tersebut adalah: <b>$jumlah</b>";
?>