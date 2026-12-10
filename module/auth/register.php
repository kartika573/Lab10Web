<?php
/**
 * Modul Autentikasi: Registrasi Pengguna Baru
 * Praktikum 11 - Autentikasi dan Manajemen Sesi PHP
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
$pesan = "";
$tipePesan = "";
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
        $tipePesan = "danger";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
        $tipePesan = "danger";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
        $tipePesan = "danger";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
                $tipePesan = "danger";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $tipePesan = "success";
                    $nama = "";
                    $email = "";
                } else {
                    $pesan = "Registrasi gagal.";
                    $tipePesan = "danger";
                }
            }
            $db->close();
        } catch (Throwable $e) {
            error_log("[Register Error] " . $e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
            $tipePesan = "danger";
        }
    }
}
?>

<div class="page-header">
    <div>
        <h2>Registrasi Pengguna</h2>
        <p class="page-meta">Buat akun baru dengan role standar pengguna (<code>user</code>).</p>
    </div>
    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/login" class="btn btn-secondary">Sudah punya akun? Login</a>
</div>

<?php if ($pesan !== ""): ?>
    <div class="alert <?= $tipePesan === "success" ? "alert-success" : "alert-danger" ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/register" class="oop-form auth-form">
    <table class="form-table">
        <tr>
            <td class="form-label-cell"><label for="reg_nama">Nama <span class="required-mark">*</span></label></td>
            <td><input id="reg_nama" type="text" name="nama" value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>" placeholder="Masukkan nama lengkap" required></td>
        </tr>
        <tr>
            <td class="form-label-cell"><label for="reg_email">Email <span class="required-mark">*</span></label></td>
            <td><input id="reg_email" type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" placeholder="contoh@email.com" required></td>
        </tr>
        <tr>
            <td class="form-label-cell"><label for="reg_password">Password <span class="required-mark">*</span></label></td>
            <td><input id="reg_password" type="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required></td>
        </tr>
        <tr>
            <td class="form-label-cell"><label for="reg_konfirmasi">Konfirmasi Password <span class="required-mark">*</span></label></td>
            <td><input id="reg_konfirmasi" type="password" name="konfirmasi" minlength="8" placeholder="Ulangi password" required></td>
        </tr>
        <tr>
            <td colspan="2" class="form-submit-cell">
                <button type="submit" class="btn btn-primary">Daftar</button>
            </td>
        </tr>
    </table>
</form>

<p class="auth-switch">Sudah punya akun? <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/login">Login di sini</a></p>
