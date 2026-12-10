<?php
/**
 * Modul Autentikasi: Login Pengguna
 * Praktikum 11 - Autentikasi dan Manajemen Sesi PHP
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);
        $db->close();

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            header("Location: " . $baseUrl . "/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log("[Login Error] " . $e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>

<div class="page-header">
    <div>
        <h2>Login Pengguna</h2>
        <p class="page-meta">Masuk untuk mengakses dashboard, profil, dan pengelolaan data.</p>
    </div>
    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/register" class="btn btn-secondary">Belum punya akun? Registrasi</a>
</div>

<?php if ($pesan !== ""): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/login" class="oop-form auth-form">
    <table class="form-table">
        <tr>
            <td class="form-label-cell"><label for="login_email">Email <span class="required-mark">*</span></label></td>
            <td><input id="login_email" type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" placeholder="Masukkan email terdaftar" required></td>
        </tr>
        <tr>
            <td class="form-label-cell"><label for="login_password">Password <span class="required-mark">*</span></label></td>
            <td><input id="login_password" type="password" name="password" placeholder="Masukkan password" required></td>
        </tr>
        <tr>
            <td colspan="2" class="form-submit-cell">
                <button type="submit" class="btn btn-primary">Login</button>
            </td>
        </tr>
    </table>
</form>

<p class="auth-switch">Belum punya akun? <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/register">Registrasi di sini</a></p>
