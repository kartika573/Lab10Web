<?php
/**
 * Class Database
 * Pustaka pengelolaan koneksi MySQLi dan operasi CRUD berbasis prepared statement.
 */
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log("[Database Connection Error] " . $e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ==================== OPERASI TABEL USERS ==================== */

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $ok && $affected > 0;
    }

    /**
     * Mencari data pengguna berdasarkan email (prepared statement).
     */
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }

    /**
     * Mendaftarkan pengguna baru dengan password yang sudah di-hash.
     * Role selalu ditetapkan sebagai 'user' di sisi server.
     */
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Mengambil daftar pengguna (tanpa password_hash) untuk halaman kelola admin.
     */
    public function getAllUsersForAdmin()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email, role FROM users ORDER BY id ASC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /* ================= OPERASI TABEL DATA_BARANG ================= */

    public function getAllBarang()
    {
        $result = $this->conn->query(
            "SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok
             FROM data_barang
             ORDER BY id_barang ASC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok
             FROM data_barang
             WHERE id_barang = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function insertBarang($nama, $kategori, $hargaBeli, $hargaJual, $stok, $gambar = null)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (nama, kategori, harga_beli, harga_jual, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $hargaBeliVal = (float) $hargaBeli;
        $hargaJualVal = (float) $hargaJual;
        $stokVal      = (int) $stok;
        $stmt->bind_param("ssddis", $nama, $kategori, $hargaBeliVal, $hargaJualVal, $stokVal, $gambar);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateBarang($id, $nama, $kategori, $hargaBeli, $hargaJual, $stok, $gambar = null)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang
             SET nama = ?, kategori = ?, harga_beli = ?, harga_jual = ?, stok = ?, gambar = ?
             WHERE id_barang = ?"
        );
        $hargaBeliVal = (float) $hargaBeli;
        $hargaJualVal = (float) $hargaJual;
        $stokVal      = (int) $stok;
        $idVal        = (int) $id;
        $stmt->bind_param("ssddisi", $nama, $kategori, $hargaBeliVal, $hargaJualVal, $stokVal, $gambar, $idVal);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $idVal = (int) $id;
        $stmt->bind_param("i", $idVal);
        $ok = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $ok && $affected > 0;
    }

    /* ================== OPERASI TABEL KATEGORI =================== */

    public function getAllKategori()
    {
        $result = $this->conn->query(
            "SELECT id_kategori, nama_kategori, keterangan
             FROM kategori
             ORDER BY id_kategori ASC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategoriById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id_kategori, nama_kategori, keterangan
             FROM kategori
             WHERE id_kategori = ?"
        );
        $idVal = (int) $id;
        $stmt->bind_param("i", $idVal);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function insertKategori($namaKategori, $keterangan = "")
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $namaKategori, $keterangan);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateKategori($id, $namaKategori, $keterangan = "")
    {
        $stmt = $this->conn->prepare(
            "UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id_kategori = ?"
        );
        $idVal = (int) $id;
        $stmt->bind_param("ssi", $namaKategori, $keterangan, $idVal);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /* =================== OPERASI TABEL ARTIKEL =================== */

    /**
     * Mengambil seluruh data artikel diurutkan berdasarkan ID terbaru (DESC).
     */
    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT id, judul, isi
             FROM artikel
             ORDER BY id DESC"
        );
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        foreach ($rows as &$row) {
            $row["id"] = (int) $row["id"];
        }
        unset($row);
        return $rows;
    }

    /**
     * Mengambil satu data artikel berdasarkan ID menggunakan prepared statement.
     */
    public function getArticleById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi
             FROM artikel
             WHERE id = ?
             LIMIT 1"
        );
        $idVal = (int) $id;
        $stmt->bind_param("i", $idVal);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        if (!$row) {
            return null;
        }
        $row["id"] = (int) $row["id"];
        return $row;
    }

    /**
     * Menambahkan artikel baru menggunakan prepared statement dan mengembalikan ID baru.
     */
    public function createArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $judul, $isi);
        $ok = $stmt->execute();
        $insertId = $ok ? (int) $stmt->insert_id : 0;
        $stmt->close();
        return $insertId;
    }

    /**
     * Memperbarui artikel berdasarkan ID menggunakan prepared statement.
     */
    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );
        $idVal = (int) $id;
        $stmt->bind_param("ssi", $judul, $isi, $idVal);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Menghapus artikel berdasarkan ID menggunakan prepared statement.
     */
    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );
        $idVal = (int) $id;
        $stmt->bind_param("i", $idVal);
        $ok = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $ok && $affected > 0;
    }

    /**
     * Menyiapkan pola LIKE. Karakter %, _, dan ! dari pengguna dibaca sebagai teks biasa.
     */
    private function buildLikePattern($keyword)
    {
        return "%" . strtr($keyword, ["!" => "!!", "%" => "!%", "_" => "!_"]) . "%";
    }

    /**
     * Menghitung artikel yang judulnya cocok dengan kata kunci (Praktikum 13).
     */
    public function countArticles($keyword)
    {
        $like = $this->buildLikePattern($keyword);
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? ESCAPE '!'"
        );
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_assoc()["total"];
        $stmt->close();
        return $total;
    }

    /**
     * Mengambil satu halaman artikel dengan LIMIT dan OFFSET (Praktikum 13).
     */
    public function searchArticles($keyword, $limit, $offset)
    {
        $like = $this->buildLikePattern($keyword);
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi, created_at
             FROM artikel
             WHERE judul LIKE ? ESCAPE '!'
             ORDER BY id DESC
             LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("sii", $like, $limit, $offset);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        foreach ($rows as &$row) {
            $row["id"] = (int) $row["id"];
        }
        unset($row);
        return $rows;
    }

    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
