<?php

echo "Satu Kondisi Positif <br>";

$kondisi_internet = true;
if ($kondisi_internet) {
    echo "Siswa dapat membuka website sekolah untuk mengakses materi pelajaran dan mengerjakan tugas secara online.";
}
echo "<br><br>";

echo "Satu kondisi negatif <br>";

$kondisi_tugas = "belum selesai";
if ($kondisi_tugas == "belum selesai") {
    echo "Siswa harus melanjutkan mengerjakan tugas tersebut sampai selesai sebelum melakukan kegiatan lain.";
}
echo "<br><br>";

echo "Dua Kondisi <br>";

$kondisi_pintu_rumah = "terbuka";

if ($kondisi_pintu_rumah == "terbuka") {
    echo "Pintu rumah terbuka,tutup pintu rumah agar tetap aman <br>";
}  {
    echo "pintu rumah tertutup maka rumah dalam keadaan aman .";
}
echo "<br><br>";

echo "Lebih dari 2 Kondisi (Rentang Nilai)<br>";
$nilai_ujian_siswa = 85 ;
if ($nilai_ujian_siswa >= 90 && $nilai_ujian_siswa <= 100) {
    echo "Mendapatkan nilai A dan dinyatakan sangat baik.<br>";
} elseif ($nilai_ujian_siswa >= 80 && $nilai_ujian_siswa <= 89) {
    echo "Mendapatkan nilai B dan dinyatakan baik.<br>";
} elseif ($nilai_ujian_siswa >= 70 && $nilai_ujian_siswa <= 79) {
    echo "Mendapatkan nilai C dan dinyatakan cukup.<br>";
} elseif ($nilai_ujian_siswa >= 60 && $nilai_ujian_siswa <= 69) {
    echo "Mendapatkan nilai D dan perlu meningkatkan belajar.<br>";
} elseif ($nilai_ujian_siswa >= 0 && $nilai_ujian_siswa <= 59) {
    echo "Mendapatkan nilai E dan dinyatakan belum lulus.<br>";
} else {
    echo "Data nilai tidak valid dan perlu diperiksa kembali.<br>";
}
echo "<br><br>";

echo "Pengkondisian Bersarang  <br>";

$jenis_kendaraan = "motor";
$kondisi_bahan_bakar = "setengah";
echo " Kendaraan ($jenis_kendaraan), BBM ($kondisi_bahan_bakar): ";
if ($jenis_kendaraan == "motor") {
    if ($kondisi_bahan_bakar == "hampir habis") {
        echo "Pengendara harus segera mengisi bensin di SPBU.";
    } elseif ($kondisi_bahan_bakar == "setengah") {
        echo "Kendaraan masih dapat digunakan untuk perjalanan sedang.";
    } elseif ($kondisi_bahan_bakar == "penuh") {
        echo "Kendaraan siap digunakan untuk perjalanan jauh.";
    } else {
        echo "Kondisi bahan bakar motor tidak dikenali.";
    }
} elseif ($jenis_kendaraan == "mobil") {
    if ($kondisi_bahan_bakar == "hampir habis") {
        echo "Mobil harus segera mengisi bensin di SPBU.";
    } elseif ($kondisi_bahan_bakar == "setengah") {
        echo "Mobil masih dapat digunakan untuk perjalanan sedang.";
    } elseif ($kondisi_bahan_bakar == "penuh") {
        echo "Mobil siap digunakan untuk perjalanan jauh.";
    } else {
        echo "Kondisi bahan bakar mobil tidak dikenali.";
    }
} else {
    echo "Jenis kendaraan tidak dikenali.";
}
echo "<br><br>";

echo "Pengkondisian dengan syarat DAN <br>";
$cuaca = "hujan";
$aktivitas = "pergi ke sekolah";
echo " Cuaca ($cuaca), Aktivitas ($aktivitas): ";
if ($cuaca == "hujan" && $aktivitas == "pergi ke sekolah") {
    echo "Siswa harus membawa payung atau jas hujan.";
} elseif ($cuaca == "panas" && $aktivitas == "olahraga di luar ruangan") {
    echo "Siswa harus membawa air minum agar tidak dehidrasi.";
} elseif ($cuaca == "dingin" && $aktivitas == "belajar di luar ruangan") {
    echo "Siswa sebaiknya memakai jaket agar tetap hangat.";
} else {
    echo "Siswa dapat menyesuaikan perlengkapan dengan kondisi cuaca dan aktivitas.";
}
echo "<br><br>";

echo "Pengkondisian dengan syarat ATAU <br>";
$tempat = "perpustakaan";
echo " Lokasi ($tempat): ";
if ($tempat == "perpustakaan" || $tempat == "ruang kelas") {
    echo "Siswa harus menjaga ketenangan agar tidak mengganggu orang lain.";
} elseif ($tempat == "lapangan" || $tempat == "taman") {
    echo "Siswa boleh melakukan aktivitas fisik seperti bermain atau berolahraga.";
} elseif ($tempat == "kantin" || $tempat == "tempat makan") {
    echo "Siswa boleh berbicara sambil makan dengan tetap menjaga sopan santun.";
}

?>