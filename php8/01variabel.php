<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar PHP</title>
</head>
<body bgcolor="greenyellow">
    <h1>PHP 8</h1>
<?php
echo "Teknik Komputer dan Jaringan";
echo "<br>";
print 'Ini hasilnya sama<br>';
echo("<br>Rumah Gemilang Indonesia<br>");
// Belajar Variabel
$nama = "Muhidin";
echo "Nama Saya: $nama";
echo "<br>";
echo 'Nama Saya: $nama';
echo "<br>";
$nama = "Najib";
echo "Nama Saya: $nama";

// konstanta
define("NAMA", "Najib");
echo "<br>";
echo "Nama Saya " . NAMA;
echo "<br>";
define("Nama", "Mujahid");
echo "Nama Kamu " . Nama;
echo "<hr>";

// Operator
$angka1 = 15;
$angka2 = 2;
echo "<h4>Operator Aritmetika</h4>";
echo "$angka1 + $angka2 = " . ($angka1 + $angka2) . "<br>";
echo "$angka1 - $angka2 = " . ($angka1 - $angka2) . "<br>";
echo "$angka1 x $angka2 = " . ($angka1 * $angka2) . "<br>";
echo "$angka1 : $angka2 = " . ($angka1 / $angka2) . "<br>";
echo "$angka1 % $angka2 = " . ($angka1 % $angka2) . "<br>";
echo "<hr>";
echo -5+5.7;
echo "<hr>";
$nilaiMatematika = 5.1;
$nilaiIPA = 6.7;
$nilaiBahasaIndonesia = 9.3;

# hitung nilai rata-rata
$rataRata = ($nilaiMatematika + $nilaiIPA + $nilaiBahasaIndonesia) / 3;

# Tampilkan data

echo "Matematika: {$nilaiMatematika} <br>";
echo "IPA: {$nilaiIPA} <br>";
echo "Bahasa Indonesia: {$nilaiBahasaIndonesia} <br>";
echo "Rata-rata: {$rataRata} <br>";

echo "<h2>Type Data Array</h2>";
$hari = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];
echo $hari[2];
echo "<br>";

$students = array("Najib", "Mujahid", "Rizki", "Ali", "Aldi", "Jay", "Syukri", "Uzair", "Fira", "Amel", "Eva");
print_r($students);
echo "<br>";
echo $students[1];
echo "<br>";
var_dump($students);
echo "<br>";
echo 3**2;
?>
</body>
</html>