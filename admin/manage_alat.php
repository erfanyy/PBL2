<?php

$page_title = 'Kelola Alat Lab';
require_once('../templates/admin_header.php');
require_once('../config/database.php');

$upload_dir = '../uploads/alat/';

$alat_to_edit = null; 
$error_message = '';
$success_message = '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT gambar_alat FROM tbl_alat WHERE id_alat = :id");
        $stmt->execute([':id' => $id_to_delete]);
        $gambar = $stmt->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM tbl_alat WHERE id_alat = :id");
        $stmt->execute([':id' => $id_to_delete]);

        if ($gambar && file_exists($upload_dir . $gambar)) {
            unlink($upload_dir . $gambar);
        }
        $success_message = "Alat berhasil dihapus.";
    } catch (PDOException $e) {
        $error_message = "Gagal menghapus alat: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    $id_alat = $_POST['id_alat'] ?? null;
    $nama_alat = $_POST['nama_alat'];
    $deskripsi = $_POST['deskripsi'];
    $jumlah_total = $_POST['jumlah_total'];
    $jumlah_tersedia = $_POST['jumlah_tersedia'];
    
    $nama_file_gambar = $_POST['gambar_lama'] ?? ''; 

    if (isset($_FILES['gambar_alat']) && $_FILES['gambar_alat']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['gambar_alat'];
        $file_name = time() . '_' . basename($file['name']); 
        $target_file = $upload_dir . $file_name;
        
        $imageType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $nama_file_gambar = $file_name;
                if ($id_alat && !empty($_POST['gambar_lama']) && file_exists($upload_dir . $_POST['gambar_lama'])) {
                    if ($_POST['gambar_lama'] != $file_name) {
                        unlink($upload_dir . $_POST['gambar_lama']);
                    }
                }
            } else { $error_message = "Gagal mengunggah file gambar."; }
        } else { $error_message = "Hanya file JPG, JPEG, PNG, & GIF yang diizinkan."; }
    }

    if (empty($error_message)) {
        try {
            if (empty($id_alat)) {
                $sql = "INSERT INTO tbl_alat (nama_alat, deskripsi, gambar_alat, jumlah_total, jumlah_tersedia) 
                        VALUES (:nama, :deskripsi, :gambar, :jumlah, :tersedia)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_alat,
                    ':deskripsi' => $deskripsi,
                    ':gambar' => $nama_file_gambar, 
                    ':jumlah' => $jumlah_total,
                    ':tersedia' => $jumlah_total 
                ]);
                $success_message = "Alat baru berhasil ditambahkan.";
            } else {
                $sql = "UPDATE tbl_alat SET 
                            nama_alat = :nama, 
                            deskripsi = :deskripsi, 
                            gambar_alat = :gambar, 
                            jumlah_total = :jumlah, 
                            jumlah_tersedia = :tersedia
                        WHERE id_alat = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_alat,
                    ':deskripsi' => $deskripsi,
                    ':gambar' => $nama_file_gambar,
                    ':jumlah' => $jumlah_total,
                    ':tersedia' => $jumlah_tersedia,
                    ':id' => $id_alat
                ]);
                $success_message = "Data alat berhasil diperbarui.";
            }
        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_alat WHERE id_alat = :id");
        $stmt->execute([':id' => $id_to_edit]);
        $alat_to_edit = $stmt->fetch();
    } catch (PDOException $e) {
        $error_message = "Gagal mengambil data: " . $e->getMessage();
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM tbl_alat ORDER BY nama_alat ASC");
    $all_alat = $stmt->fetchAll(); 
} catch (PDOException $e) {
    $error_message = "Gagal mengambil daftar alat: " . $e->getMessage();
}

?>

<div class="container" style="padding-top: 70px;">
    <h2>Kelola Alat Lab</h2>
    <p>Tambah, edit, atau hapus data alat yang bisa dipinjam.</p>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5><?php echo $alat_to_edit ? 'Edit Alat' : 'Tambah Alat Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="manage_alat.php" enctype="multipart/form-data">
                <input type="hidden" name="id_alat" value="<?php echo $alat_to_edit['id_alat'] ?? ''; ?>">
                <input type="hidden" name="gambar_lama" value="<?php echo $alat_to_edit['gambar_alat'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label for="nama_alat" class="form-label">Nama Alat</label>
                    <input type="text" class="form-control" id="nama_alat" name="nama_alat" 
                           value="<?php echo htmlspecialchars($alat_to_edit['nama_alat'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($alat_to_edit['deskripsi'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="gambar_alat" class="form-label">Gambar Alat</label>
                    <input class="form-control" type="file" id="gambar_alat" name="gambar_alat" accept="image/*">
                    <?php if (isset($alat_to_edit['gambar_alat']) && $alat_to_edit['gambar_alat']): ?>
                        <div class="mt-2">
                            <small>Gambar saat ini:</small><br>
                            <img src="<?php echo $upload_dir . htmlspecialchars($alat_to_edit['gambar_alat']); ?>" height="100">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jumlah_total" class="form-label">Jumlah Total</label>
                            <input type="number" class="form-control" id="jumlah_total" name="jumlah_total" 
                                   value="<?php echo htmlspecialchars($alat_to_edit['jumlah_total'] ?? '1'); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jumlah_tersedia" class="form-label">Jumlah Tersedia</label>
                            <input type="number" class="form-control" id="jumlah_tersedia" name="jumlah_tersedia" 
                                   value="<?php echo htmlspecialchars($alat_to_edit['jumlah_tersedia'] ?? '1'); ?>" required>
                            <small class="form-text text-muted">Saat menambah alat baru, samakan dengan 'Jumlah Total'.</small>
                        </div>
                    </div>
                </div>
                
                <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                <?php if ($alat_to_edit): ?>
                    <a href="manage_alat.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Daftar Alat Saat Ini</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Total</th>
                            <th>Tersedia</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_alat)): ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($all_alat as $alat): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="<?php echo $upload_dir . htmlspecialchars($alat['gambar_alat']); ?>" 
                                             height="50" alt="">
                                    </td>
                                    <td><?php echo htmlspecialchars($alat['nama_alat']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($alat['deskripsi'], 0, 100)) . '...'; ?></td>
                                    <td><?php echo htmlspecialchars($alat['jumlah_total']); ?></td>
                                    <td><?php echo htmlspecialchars($alat['jumlah_tersedia']); ?></td>
                                    <td>
                                        <a href="?action=edit&id=<?php echo $alat['id_alat']; ?>" class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $alat['id_alat']; ?>" class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                           <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once('../templates/admin_footer.php');
?>