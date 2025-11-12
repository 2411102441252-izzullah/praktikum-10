<?php
// Pastikan form disubmit dan data tahun diterima
if (isset($_POST['tahun'])) {
    $tahun = (int)$_POST['tahun'];

    // Aturan tahun kabisat:
    // 1. Habis dibagi 4, TETAPI tidak habis dibagi 100
    // 2. ATAU habis dibagi 400

    if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
        $hasil = "adalah *Tahun Kabisat*.";
    } else {
        $hasil = "bukan Tahun Kabisat.";
    }

    echo "<h2>Hasil Pengecekan</h2>";
    echo "Tahun *" . $tahun . "* " . $hasil;
} else {
    echo "Silakan masukkan tahun melalui form.";
}
?>