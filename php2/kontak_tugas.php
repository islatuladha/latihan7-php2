<!DOCTYPE html>
<html>
<head>
    <title>Data Kontak</title>
</head>
<body>
    <h2>Informasi Kontak</h2>
    <?php
    $kontak = [
        "Nama" => "Islatul Adha",
        "Email" => "islaha@example.com",
        "Telepon" => "87762074905"
    ];

    foreach ($kontak as $key => $value) {
        echo "<b>$key:</b> $value <br>";
    }
    ?>
</body>
</html>