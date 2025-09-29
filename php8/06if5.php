<?php
$nilai = "a";
$nilai = strtoupper($nilai);

if ($nilai == "A") {
    echo "Nilai Anda $nilai, Anda <b>Istimewa</b>";
} elseif ($nilai == "B") {
    echo "Nilai Anda $nilai, Anda <b>Baik</b>";
} elseif ($nilai == "C") {
    echo "Nilai Anda $nilai, Anda <b>Cukup</b>";
} elseif ($nilai == "D") {
    echo "Nilai Anda $nilai, Anda <b>Kurang</b>";
} elseif ($nilai == "E") {
    echo "Nilai Anda $nilai, Anda <b>Sangat Kurang</b>";
} else {
    echo "Nilai A s.d E, jangan $nilai";
}