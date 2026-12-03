<?php
/**
 * Latihan Pengayaan A: Class Produk dengan Property Private
 * Mahasiswa: Kartika Juliana Sasongko (312310267) - TI.25.1D
 */
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = (float) $harga;
        $this->stok  = (int) $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if (!is_numeric($hargaBaru) || $hargaBaru < 0) {
            return false;
        }
        $this->harga = (float) $hargaBaru;
        return true;
    }

    public function tambahStok($jumlah)
    {
        if (!is_numeric($jumlah) || (int) $jumlah <= 0) {
            return false;
        }
        $this->stok += (int) $jumlah;
        return true;
    }

    public function tampilkanInfo()
    {
        echo "Kode Produk: " . htmlspecialchars((string) $this->kode, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama Produk: " . htmlspecialchars((string) $this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok Tersedia: " . (int) $this->stok . " unit";
    }
}

$produk1 = new Produk("PRD-001", "Laptop Asus Vivobook", 7500000, 10);
$produk2 = new Produk("PRD-002", "Mouse Wireless Logitech", 250000, 25);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengayaan A: Class Produk</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f8fafc; color: #1e293b; margin: 30px; line-height: 1.6; }
        .card { max-width: 780px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h2 { color: #1e3a8a; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-top: 12px; }
        .box { background: #f1f5f9; border-left: 4px solid #2563eb; padding: 12px 16px; border-radius: 6px; }
        .box.updated { border-left-color: #16a34a; background: #f0fdf4; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Latihan Pengayaan A — Class Produk (Property Private)</h2>

        <h3>Data Produk Awal</h3>
        <div class="grid">
            <div class="box">
                <strong>Produk 1:</strong><br>
                <?php $produk1->tampilkanInfo(); ?>
            </div>
            <div class="box">
                <strong>Produk 2:</strong><br>
                <?php $produk2->tampilkanInfo(); ?>
            </div>
        </div>

        <?php
        $produk1->ubahHarga(7250000);
        $produk1->tambahStok(5);
        $produk2->tambahStok(10);
        ?>

        <h3 style="margin-top: 22px;">Setelah Memanggil <code>ubahHarga()</code> dan <code>tambahStok()</code></h3>
        <div class="grid">
            <div class="box updated">
                <strong>Produk 1 (Harga diubah &amp; stok +5):</strong><br>
                <?php $produk1->tampilkanInfo(); ?>
            </div>
            <div class="box updated">
                <strong>Produk 2 (Stok +10):</strong><br>
                <?php $produk2->tampilkanInfo(); ?>
            </div>
        </div>
    </div>
</body>
</html>
