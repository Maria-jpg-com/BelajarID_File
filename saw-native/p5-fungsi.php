<?php

require_once __DIR__ . '/p5-funtions.php';

// 1. Panggil hitung_total dengan diskon 10% (0.1) -> 25000 * 3 * 0.9 = 67500
echo "Dengan diskon 10%: " . rupiah(hitung_total(25000, 3, 0.1)) . "<br>";

// 2. Panggil hitung_total tanpa argumen diskon (otomatis memakai nilai default $diskon = 0)
echo "Tanpa diskon (default 0): " . rupiah(hitung_total(25000, 3)) . "<br>";

// 3. Uji scope variabel di dalam fungsi
$x = 10;

function uji_scope()
{
    // Secara default, variabel di luar fungsi tidak bisa diakses langsung (akan memicu Warning: Undefined variable $x)
    echo "Nilai \$x di dalam fungsi: " . ($x ?? '(tidak terdefinisi / undefined)');
}

uji_scope();