<?php
session_start();
require_once('config/database.php');

if (isset($_SESSION['member_loggedin']) && $_SESSION['member_loggedin'] === true) {
    header("Location: member_dashboard.php");
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    if (empty($email) || empty($password)) {
        $error_message = "Email dan password harus diisi.";
    } else {
        try {
            $sql = "SELECT * FROM tbl_members WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $member = $stmt->fetch();

            if ($member && password_verify($password, $member['password'])) {
                session_regenerate_id(true); 
                $_SESSION['member_loggedin'] = true;
                $_SESSION['member_id'] = $member['id_member'];
                $_SESSION['member_nama'] = $member['nama_lengkap'];
                
                header("Location: member_dashboard.php"); 
                exit;
            } else {
                $error_message = "Email atau password salah.";
            }
        } catch (PDOException $e) {
            $error_message = "Koneksi database gagal: " . $e->getMessage();
        }
    }
}

$page_title = 'Login Member';
require_once('templates/header.php'); 
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Login Peminjam</h4>
                </div>
                <div class="card-body">
                    <?php if ($error_message): ?><div class="alert alert-danger"><?php echo $error_message; ?></div><?php endif; ?>
                    
                    <form method="POST" action="member_login.php">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Login</button>
                        <p class="mt-3">Belum punya akun? <a href="member_register.php">Daftar di sini</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once('templates/footer.php');
?>