<?php
$nilai = 100;

switch (true) {
    case ($nilai >= 80 && $nilai <= 100):
        echo "Nilai Anda $nilai, Anda <b>Istimewa</b>";
        break;
    case ($nilai >= 70 && $nilai < 80):
        echo "Nilai Anda $nilai, Anda <b>Baik</b>";
        break;
    case ($nilai >= 60 && $nilai < 70):
        echo "Nilai Anda $nilai, Anda <b>Cukup</b>";
        break;
    case ($nilai >= 50 && $nilai < 60):
        echo "Nilai Anda $nilai, Anda <b>Kurang</b>";
        break;
    case ($nilai >= 0 && $nilai < 50):
        echo "Nilai Anda $nilai, Anda <b>Sangat Kurang</b>";
        break;
    
    default:
        echo "Input nilai 0 s.d 100, jangan <b>$nilai</b>";
        break;
}
