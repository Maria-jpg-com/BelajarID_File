<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan Perulangan PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            line-height: 1.5;
        }
        section {
            margin-bottom: 32px;
        }
        table {
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px 12px;
            text-align: left;
        }
        .bintang {
            font-family: monospace;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <section>
        <h2>1. Tabel Harga Grosir (1–10 Pcs)</h2>
        <?php
        $hargaSatuan = 3000;

        echo "<table>";
        echo "<tr><th>Pcs</th><th>Total</th><th>Keterangan</th></tr>";

        for ($i = 1; $i <= 10; $i++) {
            $total = $i * $hargaSatuan;
            $keterangan = ($i >= 5) ? "«hemat»" : "-";

            echo "<tr>";
            echo "<td>" . $i . "</td>";
            echo "<td>Rp " . number_format($total, 0, ',', '.') . "</td>";
            echo "<td>" . htmlspecialchars($keterangan, ENT_QUOTES, 'UTF-8') . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        ?>
    </section>

    <section>
        <h2>2. Segitiga Bintang (Normal &amp; Terbalik)</h2>
        <div class="bintang">
            <?php
            echo "<strong>Segitiga Normal:</strong><br>";
            for ($baris = 1; $baris <= 5; $baris++) {
                for ($kolom = 1; $kolom <= $baris; $kolom++) {
                    echo "* ";
                }
                echo "<br>";
            }

            echo "<br><strong>Segitiga Terbalik:</strong><br>";
            for ($baris = 5; $baris >= 1; $baris--) {
                for ($kolom = 1; $kolom <= $baris; $kolom++) {
                    echo "* ";
                }
                echo "<br>";
            }
            ?>
        </div>
    </section>

    <section>
        <h2>3. Tabel Harga dengan continue &amp; break</h2>
        <?php
        echo "<table>";
        echo "<tr><th>Pcs</th><th>Total</th><th>Keterangan</th></tr>";

        for ($i = 1; $i <= 10; $i++) {
            // Lewati jumlah pcs ganjil
            if ($i % 2 !== 0) {
                continue;
            }

            $total = $i * $hargaSatuan;

            // Hentikan loop jika total melebihi Rp20.000
            if ($total > 20000) {
                break;
            }

            $keterangan = ($i >= 5) ? "«hemat»" : "-";

            echo "<tr>";
            echo "<td>" . $i . "</td>";
            echo "<td>Rp " . number_format($total, 0, ',', '.') . "</td>";
            echo "<td>" . htmlspecialchars($keterangan, ENT_QUOTES, 'UTF-8') . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        ?>
    </section>

</body>
</html>