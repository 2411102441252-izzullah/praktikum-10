<?php
// Mengambil bulan saat ini dalam bentuk angka (1-12)
$bulan_angka = (int)date('n');

// Menentukan nama bulan
$nama_bulan = date('F'); // Contoh: 'November'

// Mengambil tahun saat ini untuk cek kabisat (hanya untuk Februari)
$tahun = (int)date('Y');

// Fungsi sederhana untuk cek kabisat
function isKabisat($tahun) {
    return (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0));
}

$jumlah_hari = 0;

// Menggunakan SWITCH berdasarkan angka bulan
switch ($bulan_angka) {
    // Bulan dengan 31 hari
    case 1: // Januari
    case 3: // Maret
    case 5: // Mei
    case 7: // Juli
    case 8: // Agustus
    case 10: // Oktober
    case 12: // Desember
        $jumlah_hari = 31;
        break;

    // Bulan dengan 30 hari
    case 4: // April
    case 6: // Juni
    case 9: // September
    case 11: // November
        $jumlah_hari = 30;
        break;

    // Februari (28 atau 29 hari)
    case 2:
        if (isKabisat($tahun)) {
            $jumlah_hari = 29;
            $keterangan = "Tahun *" . $tahun . "* adalah tahun kabisat.";
        } else {
            $jumlah_hari = 28;
            $keterangan = "Tahun *" . $tahun . "* bukan tahun kabisat.";
        }
        break;

    default:
        $nama_bulan = "Tidak Dikenal";
        $jumlah_hari = 0;
        $keterangan = "Error: Bulan tidak valid.";
        break;
}

echo "<h2>Jumlah Hari Bulan Saat Ini</h2>";
echo "Bulan Saat Ini: *" . $nama_bulan . " (" . $bulan_angka . ")*<br>";
echo "Jumlah Hari: *" . $jumlah_hari . " hari*<br>";
if (isset($keterangan)) {
    echo $keterangan;
}
?>