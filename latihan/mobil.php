<?php
/**
 * Latihan 2.2: Praktik Class Mobil (sesuai contoh Modul Praktikum 10)
 * Mahasiswa: Kartika Juliana Sasongko (312310267) - TI.25.1D
 */
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Praktik Class Mobil - PHP OOP</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f8fafc; color: #1e293b; margin: 30px; line-height: 1.6; }
        .card { max-width: 720px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h2 { color: #1e3a8a; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        h3 { color: #0f172a; margin-top: 18px; margin-bottom: 6px; }
        .box { background: #f1f5f9; border-left: 4px solid #2563eb; padding: 12px 16px; border-radius: 6px; }
        .meta { font-size: 13px; color: #64748b; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Praktik Class Mobil (PHP OOP)</h2>
        <div class="box">
            <?php
            $mobilA = new Mobil();
            $mobilB = new Mobil("Hijau", "Toyota", 250000000);

            echo "<h3>Mobil pertama</h3>";
            $mobilA->tampilkanInfo();

            $mobilA->gantiWarna("Merah");
            echo "<h3>Mobil pertama setelah ganti warna</h3>";
            $mobilA->tampilkanInfo();

            echo "<h3>Mobil kedua</h3>";
            $mobilB->tampilkanInfo();
            ?>
        </div>
        <p class="meta">Praktikum 10 — Kartika Juliana Sasongko (312310267) | TI.25.1D</p>
    </div>
</body>
</html>
