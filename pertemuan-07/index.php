<?php
require 'data-hewan.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Praktikum Pertemuan 7</title>
</head>

<body>
    <h3>Data Hewan :</h3>
    <?php
    $kucing = new Kucing();

    $kucing->setNama("Maomao");
    $kucing->setUmur(3);
    ?>

    <?php echo "Nama : " . $kucing->getNama() ?> <br>
    <?php echo "Umur : " . $kucing->getUmur() ?> <br>
    <?php echo "Jenis : " . $kucing->getJenis() ?> <br>
    <?php echo "Suara : " . $kucing->getSuara() ?> <br>

    <?php
    $anjing = new Anjing();

    $anjing->setNama("Tugarin");
    $anjing->setUmur(5);
    ?>

    <br>

    <?php echo "Nama : " . $anjing->getNama() ?> <br>
    <?php echo "Umur : " . $anjing->getUmur() ?> <br>
    <?php echo "Jenis : " . $anjing->getJenis() ?> <br>
    <?php echo "Suara : " . $anjing->getSuara() ?> <br>
</body>

</html>