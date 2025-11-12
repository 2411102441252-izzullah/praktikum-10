<?php
if (isset($_POST['golongan']) && isset($_POST['jam_kerja'])) {
    $golongan = $_POST['golongan'];
    $jam_kerja = (int)$_POST['jam_kerja'];
    $upah_lembur_per_jam = 3000;
    $batas_normal = 48;

    // Menentukan upah normal per jam berdasarkan golongan
    switch ($golongan) {
        case 'A':
            $upah_normal_per_jam = 4000;
            break;
        case 'B':
            $upah_normal_per_jam = 5000;
            break;
        case 'C':
            $upah_normal_per_jam = 6000;
            break;
        case 'D':
            $upah_normal_per_jam = 7500;
            break;
        default:
            $upah_normal_per_jam = 0; // Jika golongan tidak terdefinisi
            break;
    }

    if ($jam_kerja > $batas_normal) {
        $jam_lembur = $jam_kerja - $batas_normal;
        $upah_normal = $batas_normal * $upah_normal_per_jam;
        $upah_lembur = $jam_lembur * $upah_lembur_per_jam;
        $total_upah = $upah_normal + $upah_lembur;

        $keterangan_upah = "Normal: " . $batas_normal . " jam (@Rp. " . number_format($upah_normal_per_jam) . ") + Lembur: " . $jam_lembur . " jam (@Rp. " . number_format($upah_lembur_per_jam) . ")";

    } else {
        $jam_lembur = 0;
        $upah_normal = $jam_kerja * $upah_normal_per_jam;
        $upah_lembur = 0;
        $total_upah = $upah_normal;

        $keterangan_upah = "Normal: " . $jam_kerja . " jam (@Rp. " . number_format($upah_normal_per_jam) . ")";
    }

    echo "<h2>Rincian Upah Karyawan</h2>";
    echo "Golongan: *" . $golongan . "*<br>";
    echo "Jam Kerja Total: *" . $jam_kerja . " jam*<br>";
    echo "Upah Normal per Jam: Rp. " . number_format($upah_normal_per_jam) . "<br>";
    echo "Upah Lembur per Jam: Rp. " . number_format($upah_lembur_per_jam) . "<br>";
    echo "Rincian Hitungan: " . $keterangan_upah . "<br>";
    echo "Total Upah yang Diterima: *Rp. " . number_format($total_upah, 0, ',', '.') . "*";

} else {
    echo "Silakan lengkapi form golongan dan jam kerja.";
}
?>