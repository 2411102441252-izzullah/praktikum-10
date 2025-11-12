<?php
// Menerima input dari form
$bilangan = $_POST['bil'];
?>
<html>
<head>
    <title>Mencari Status Bilangan</title>
</head>
<body>
    <h1>Mencari Status Bilangan</h1>

    <?php
    if ($bilangan > 0) {
        $status = "positif";
    }
    else {
        if ($bilangan < 0) {
            $status = "negatif";
        }
        else {
            $status = "nol";
        }
    }

    echo "<p>Bilangan " . $bilangan . " adalah bilangan <b>" . $status . "</b>.</p>";
    ?>

</body>
</html>