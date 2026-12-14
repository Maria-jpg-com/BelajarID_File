<?php

// Perulangan for: cetak angka 1 sampai 10
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
echo "<br>";

// Perulangan while: hitung mundur dari 5 ke 1
$n = 5;
while ($n > 0) {
    echo "<br>" . $n;
    $n--; // Tanpa baris ini, perulangan akan berjalan tanpa henti (infinite loop)
}

// Tabel perkalian 5x5 menggunakan nested for loop
echo "<br><br>";
echo "<table border='1' cellpadding='6'>";
for ($r = 1; $r <= 5; $r++) {
    echo "<tr>";
    for ($c = 1; $c <= 5; $c++) {
        echo "<td>" . ($r * $c) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";

// Daftar hari menggunakan foreach loop
$hari = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat"];
echo "<ul>";
foreach ($hari as $h) {
    echo "<li>" . htmlspecialchars($h, ENT_QUOTES, 'UTF-8') . "</li>";
}
echo "</ul>";