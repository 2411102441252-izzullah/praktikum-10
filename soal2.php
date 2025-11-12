<?php
if (isset($_POST['jam_kerja'])) {
    $jam_kerja = (int)$_POST['jam_kerja'];
    $upah_normal_per_jam = 5000;
    $upah_lembur_per_jam = 7000;
    $batas_normal = 48;

    if ($jam_kerja > $batas_normal) {
        $jam_lembur = $jam_kerja - $batas_normal;
        $upah_normal = $batas_normal * $upah_normal_per_jam;
        $upah_lembur = $jam_lembur * $upah_lembur_per_jam;
        $total_upah = $upah_normal + $upah_lembur;

        $keterangan = "Normal: " . $batas_normal . " jam (@Rp. " . number_format($upah_normal_per_jam) . ") + Lembur: " . $jam_lembur . " jam (@Rp. " . number_format($upah_lembur_per_jam) . ")";

    } else {
        $jam_lembur = 0;
        $upah_normal = $jam_kerja * $upah_normal_per_jam;
        $upah_lembur = 0;
        $total_upah = $upah_normal;
        
        $keterangan = "Normal: " . $jam_kerja . " jam (@Rp. " . number_format($upah_normal_per_jam) . ")";
    }

    echo "<h2>Rincian Upah</h2>";
    echo "Jumlah Jam Kerja: *" . $jam_kerja . " jam*<br>";
    echo "Rincian Hitungan: " . $keterangan . "<br>";
    echo "Total Upah yang Diterima: *Rp. " . number_format($total_upah, 0, ',', '.') . "*";

} else {
    echo "Silakan masukkan jam kerja melalui form.";
}
?>