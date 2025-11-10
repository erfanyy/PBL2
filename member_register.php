<?php
session_start();
require_once('config/database.php');

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $nomor_identitas = $_POST['nomor_identitas'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if ($password !== $password_confirm) {
        $error_message = "Konfirmasi password tidak cocok.";
    } elseif (empty($nama_lengkap) || empty($email) || empty($password)) {
        $error_message = "Nama, email, dan password wajib diisi.";
    } else {
        try {
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM tbl_members WHERE email = :email");
            $stmt_check->execute([':email' => $email]);
            
            if ($stmt_check->fetchColumn() > 0) {
                $error_message = "Email ini sudah terdaftar.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $sql = "INSERT INTO tbl_members (nama_lengkap, email, password, nomor_identitas) 
                        VALUES (:nama, :email, :pass, :identitas)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_lengkap,
                    ':email' => $email,
                    ':pass' => $hashed_password,
                    ':identitas' => $nomor_identitas
                ]);
                $success_message = "Registrasi berhasil! Silakan <a href='member_login.php'>login</a>.";
            }
        } catch (PDOException $e) {
            $error_message = "Gagal mendaftar: " . $e->getMessage();
        }
    }
}

$page_title = 'Registrasi Member';
require_once('templates/header.php'); 
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Registrasi Peminjam</h4>
                </div>
                <div class="card-body">
                    <?php if ($error_message): ?><div class="alert alert-danger"><?php echo $error_message; ?></div><?php endif; ?>
                    <?php if ($success_message): ?><div class="alert alert-success"><?php echo $success_message; ?></div><?php endif; ?>
                    
                    <?php if (!$success_message):?>
                    <form method="POST" action="member_register.php">
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="nomor_identitas" class="form-label">Nomor Identitas (NIM/NIP)</label>
                            <input type="text" class="form-control" id="nomor_identitas" name="nomor_identitas">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                        </div>
                        <button type="submit" name="register" class="btn btn-primary">Daftar</button>
                        <p class="mt-3">Sudah punya akun? <a href="member_login.php">Login di sini</a></p>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once('templates/footer.php');
?>