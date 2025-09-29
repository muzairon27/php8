<?php
$nilai = -120;

# Pendekatan batas atas (nilai tinggi)
if($nilai < 0 ) {
    echo "Input nilai 0 s.d 100, jangan <b>$nilai</b>";
} elseif($nilai < 50 ) {
    echo "Nilai Anda $nilai, Maaf Anda Tidak Lulus";
} elseif($nilai < 60) {
    echo "Nilai Anda $nilai, Anda Her";
} elseif($nilai <= 100) {
    echo "Nilai Anda $nilai, Selamat Anda Lulus";
} else {
    echo "Input nilai 0 s.d 100, jangan <b>$nilai</b>";
}