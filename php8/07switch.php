<?php
$nilai = "e";
$nilai = strtoupper($nilai);

switch ($nilai) {
    case 'A':
        echo "Nilai Anda $nilai, Anda <b>Istimewa</b>";
        break;
    case 'B':
        echo "Nilai Anda $nilai, Anda <b>Baik</b>";
        break;
    case 'C':
        echo "Nilai Anda $nilai, Anda <b>Cukup</b>";
        break;
    case 'D':
        echo "Nilai Anda $nilai, Anda <b>Kurang</b>";
        break;
    case 'E':
        echo "Nilai Anda $nilai, Anda <b>Sangat Kurang</b>";
        break;
    
    default:
        echo "Nilai A s.d E, jangan $nilai";
        break;
}