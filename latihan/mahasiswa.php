<?php
/**
 * Latihan 1: Class Mahasiswa dan Independensi Object
 * Mahasiswa: Kartika Juliana Sasongko (312310267) - TI.25.1D
 */
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars((string) $this->nim, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars((string) $this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Program Studi: " . htmlspecialchars((string) $this->programStudi, ENT_QUOTES, "UTF-8");
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("312310267", "Kartika Juliana Sasongko", "Teknik Informatika");
$mhs2 = new Mahasiswa("312310268", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312310269", "Siti Aminah", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan 1: Class Mahasiswa</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f8fafc; color: #1e293b; margin: 30px; line-height: 1.6; }
        .card { max-width: 820px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h2 { color: #1e3a8a; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin: 14px 0; }
        .item { background: #f1f5f9; border-left: 4px solid #2563eb; padding: 12px 14px; border-radius: 6px; }
        .item.changed { border-left-color: #16a34a; background: #f0fdf4; }
        .item h4 { margin: 0 0 8px 0; color: #0f172a; }
        .note { background: #eff6ff; border: 1px solid #bfdbfe; padding: 12px 14px; border-radius: 6px; margin-top: 16px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Latihan 1 — Class Mahasiswa (3 Object Independen)</h2>

        <h3>Kondisi Awal Ketiga Object Mahasiswa</h3>
        <div class="grid">
            <div class="item">
                <h4>Object 1 ($mhs1)</h4>
                <?php $mhs1->tampilkanData(); ?>
            </div>
            <div class="item">
                <h4>Object 2 ($mhs2)</h4>
                <?php $mhs2->tampilkanData(); ?>
            </div>
            <div class="item">
                <h4>Object 3 ($mhs3)</h4>
                <?php $mhs3->tampilkanData(); ?>
            </div>
        </div>

        <?php $mhs2->ubahProgramStudi("Teknik Informatika"); ?>

        <h3>Kondisi Setelah <code>$mhs2-&gt;ubahProgramStudi("Teknik Informatika")</code></h3>
        <div class="grid">
            <div class="item">
                <h4>Object 1 ($mhs1)</h4>
                <?php $mhs1->tampilkanData(); ?>
            </div>
            <div class="item changed">
                <h4>Object 2 ($mhs2) — Berubah</h4>
                <?php $mhs2->tampilkanData(); ?>
            </div>
            <div class="item">
                <h4>Object 3 ($mhs3)</h4>
                <?php $mhs3->tampilkanData(); ?>
            </div>
        </div>

        <div class="note">
            <strong>Kesimpulan:</strong> Perubahan property <code>programStudi</code> pada <code>$mhs2</code> hanya memengaruhi object <code>$mhs2</code>.
            Object <code>$mhs1</code> dan <code>$mhs3</code> tetap mempertahankan datanya masing-masing (bersifat independen).
        </div>
    </div>
</body>
</html>
