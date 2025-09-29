<?php
$nilai = 120;

# Pendekatan batas bawah (nilai rendah)
if($nilai > 100) {
    echo "Input nilai 0 s.d 100, jangan <b>$nilai</b>";
} elseif($nilai >= 60) {
    echo "Nilai Anda $nilai, Selamat Anda Lulus";
} elseif($nilai >= 50) {
    echo "Nilai Anda $nilai, Anda Her";
} elseif($nilai >= 0) {
    echo "Nilai Anda $nilai, Maaf Anda Tidak Lulus";
} else {
    echo "Input nilai 0 s.d 100, jangan <b>$nilai</b>";
}