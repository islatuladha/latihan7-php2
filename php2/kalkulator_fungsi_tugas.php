<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Fungsi PHP</title>
</head>
<body>
    <h2>Kalkulator Sederhana</h2>
    <form method="POST" action="">
        Bilangan 1: <input type="number" name="bil1" required><br><br>
        Bilangan 2: <input type="number" name="bil2" required><br><br>

        <input type="submit" name="tambah" value="Penjumlahan">
        <input type="submit" name="kurang" value="Pengurangan">
        <input type="submit" name="kali" value="Perkalian">
        <input type="submit" name="bagi" value="Pembagian">
    </form>

    <br>
    <?php
    function tambah($a, $b) {
        return $a + $b;
    }
    function kurang($a, $b) {
        return $a - $b;
    }
    function kali($a, $b) {
        return $a * $b;
    }
    function bagi($a, $b) {
        if ($b != 0) {
            return $a / $b;
        } else {
            return "Tidak dapat dibagi dengan 0";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $bil1 = $_POST['bil1'];
        $bil2 = $_POST['bil2'];

        if (isset($_POST['tambah'])) {
            $hasil = tambah($bil1, $bil2);
            $op = "Penjumlahan";
        } elseif (isset($_POST['kurang'])) {
            $hasil = kurang($bil1, $bil2);
            $op = "Pengurangan";
        } elseif (isset($_POST['kali'])) {
            $hasil = kali($bil1, $bil2);
            $op = "Perkalian";
        } elseif (isset($_POST['bagi'])) {
            $hasil = bagi($bil1, $bil2);
            $op = "Pembagian";
        }

        echo "<h3>Hasil $op:</h3>";
        echo "<b>$bil1</b> dan <b>$bil2</b> = <b>$hasil</b>";
    }
    ?>
</body>
</html>