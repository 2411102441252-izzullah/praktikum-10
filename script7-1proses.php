<?php
// Menerima input dari form
$bilangan1 = $_POST['bil1']; // membaca input bilangan pertama
$bilangan2 = $_POST['bil2']; // membaca input bilangan kedua
$bilangan3 = $_POST['bil3']; // membaca input bilangan ketiga
?>
<html>
<head>
    <title>Mencari Bilangan Terbesar dari 3 Bilangan</title>
</head>
<body>
    <h1>Mencari Bilangan Terbesar dari 3 Bilangan</h1>

    <?php
    if ($bilangan1 > $bilangan2) {
        $maxSementara = $bilangan1;
    }
    else {
        $maxSementara = $bilangan2;
    }

    if ($bilangan3 > $maxSementara) {
        $maxAkhir = $bilangan3;
    }
    else {
        $maxAkhir = $maxSementara;
    }

    echo "<p>Nilai maksimum dari " . $bilangan1 . ", " . $bilangan2 . ", dan " . $bilangan3 . " adalah <b>" . $maxAkhir . "</b>.</p>";
    ?>

</body>
</html>