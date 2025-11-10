<?php
// admin/manage_ruangan.php

$page_title = 'Kelola Ruangan Lab';
require_once('../templates/admin_header.php');
require_once('../config/database.php');

$upload_dir = '../uploads/ruang/';

$ruang_to_edit = null; 
$error_message = '';
$success_message = '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT gambar_ruang FROM tbl_ruangan WHERE id_ruang = :id"); 
        $stmt->execute([':id' => $id_to_delete]);
        $gambar = $stmt->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM tbl_ruangan WHERE id_ruang = :id"); 
        $stmt->execute([':id' => $id_to_delete]);

        if ($gambar && file_exists($upload_dir . $gambar)) {
            unlink($upload_dir . $gambar);
        }
        $success_message = "Ruang berhasil dihapus.";
    } catch (PDOException $e) {
        $error_message = "Gagal menghapus ruang: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    $id_ruang = $_POST['id_ruang'] ?? null;
    $nama_ruang = $_POST['nama_ruang'];
    $lokasi = $_POST['lokasi'];
    $kapasitas = $_POST['kapasitas'];
    $status = $_POST['status'];

    $nama_file_gambar = $_POST['gambar_lama'] ?? ''; 

    if (isset($_FILES['gambar_ruang']) && $_FILES['gambar_ruang']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['gambar_ruang'];
        $file_name = time() . '_' . basename($file['name']); 
        $target_file = $upload_dir . $file_name;
        
        $imageType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $nama_file_gambar = $file_name;
                if ($id_ruang && !empty($_POST['gambar_lama']) && file_exists($upload_dir . $_POST['gambar_lama'])) {
                    if ($_POST['gambar_lama'] != $file_name) {
                        unlink($upload_dir . $_POST['gambar_lama']);
                    }
                }
            } else { $error_message = "Gagal mengunggah file gambar."; }
        } else { $error_message = "Hanya file JPG, JPEG, PNG, & GIF yang diizinkan."; }
    }

    if (empty($error_message)) {
        try {
            if (empty($id_ruang)) {
                $sql = "INSERT INTO tbl_ruangan (nama_ruang, lokasi, kapasitas, gambar_ruang, status) 
                        VALUES (:nama, :lokasi, :kapasitas, :gambar, :status)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_ruang,
                    ':lokasi' => $lokasi,
                    ':kapasitas' => $kapasitas,
                    ':gambar' => $nama_file_gambar, 
                    ':status' => $status
                ]);
                $success_message = "Ruang baru berhasil ditambahkan.";
            } else {
                $sql = "UPDATE tbl_ruangan SET 
                            nama_ruang = :nama, 
                            lokasi = :lokasi, 
                            kapasitas = :kapasitas, 
                            gambar_ruang = :gambar, 
                            status = :status 
                        WHERE id_ruang = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_ruang,
                    ':lokasi' => $lokasi,
                    ':kapasitas' => $kapasitas,
                    ':gambar' => $nama_file_gambar,
                    ':status' => $status,
                    ':id' => $id_ruang 
                ]);
                $success_message = "Data ruang berhasil diperbarui.";
            }
        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_ruangan WHERE id_ruang = :id");
        $stmt->execute([':id' => $id_to_edit]);
        $ruang_to_edit = $stmt->fetch();
    } catch (PDOException $e) {
        $error_message = "Gagal mengambil data: " . $e->getMessage();
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM tbl_ruangan ORDER BY nama_ruang ASC");
    $all_ruangan = $stmt->fetchAll(); 
} catch (PDOException $e) {
    $error_message = "Gagal mengambil daftar ruang: " . $e->getMessage();
}

?>

<div class="container" style="padding-top: 70px;">
    <h2>Kelola Ruang Lab</h2>
    <p>Tambah, edit, atau hapus data ruang lab yang bisa dipinjam.</p>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5><?php echo $ruang_to_edit ? 'Edit Ruang' : 'Tambah Ruang Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="manage_ruangan.php" enctype="multipart/form-data">
                <input type="hidden" name="id_ruang" value="<?php echo $ruang_to_edit['id_ruang'] ?? ''; ?>">
                <input type="hidden" name="gambar_lama" value="<?php echo $ruang_to_edit['gambar_ruang'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label for="nama_ruang" class="form-label">Nama Ruang</label>
                    <input type="text" class="form-control" id="nama_ruang" name="nama_ruang" 
                           value="<?php echo htmlspecialchars($ruang_to_edit['nama_ruang'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="lokasi" class="form-label">Lokasi</label>
                    <input type="text" class="form-control" id="lokasi" name="lokasi" 
                           value="<?php echo htmlspecialchars($ruang_to_edit['lokasi'] ?? ''); ?>">
                </div>
                
                <div class="mb-3">
                    <label for="kapasitas" class="form-label">Kapasitas (Orang)</label>
                    <input type="number" class="form-control" id="kapasitas" name="kapasitas" 
                           value="<?php echo htmlspecialchars($ruang_to_edit['kapasitas'] ?? '0'); ?>">
                </div>

                <div class="mb-3">
                    <label for="gambar_ruang" class="form-label">Gambar Ruang</label>
                    <input class="form-control" type="file" id="gambar_ruang" name="gambar_ruang" accept="image/*">
                    <?php if (isset($ruang_to_edit['gambar_ruang']) && $ruang_to_edit['gambar_ruang']): ?>
                        <div class="mt-2">
                            <small>Gambar saat ini:</small><br>
                            <img src="<?php echo $upload_dir . htmlspecialchars($ruang_to_edit['gambar_ruang']); ?>" height="100">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="Tersedia" <?php echo (isset($ruang_to_edit['status']) && $ruang_to_edit['status'] == 'Tersedia') ? 'selected' : ''; ?>>
                            Tersedia
                        </option>
                        <option value="Perbaikan" <?php echo (isset($ruang_to_edit['status']) && $ruang_to_edit['status'] == 'Perbaikan') ? 'selected' : ''; ?>>
                            Perbaikan
                        </option>
                        <option value="Tidak Tersedia" <?php echo (isset($ruang_to_edit['status']) && $ruang_to_edit['status'] == 'Tidak Tersedia') ? 'selected' : ''; ?>>
                            Tidak Tersedia
                        </option>
                    </select>
                </div>
                
                <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                <?php if ($ruang_to_edit): ?>
                    <a href="manage_ruangan.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Daftar Ruang Saat Ini</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Nama Ruang</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_ruangan)): ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($all_ruangan as $ruang): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="<?php echo $upload_dir . htmlspecialchars($ruang['gambar_ruang']); ?>" 
                                             height="50" alt="">
                                    </td>
                                    <td><?php echo htmlspecialchars($ruang['nama_ruang']); ?></td>
                                    <td><?php echo htmlspecialchars($ruang['lokasi']); ?></td>
                                    <td><?php echo htmlspecialchars($ruang['kapasitas']); ?></td>
                                    <td>
                                        <span class="badge <?php 
                                            echo $ruang['status'] == 'Tersedia' ? 'bg-success' : 'bg-warning'; 
                                        ?>">
                                            <?php echo htmlspecialchars($ruang['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?action=edit&id=<?php echo $ruang['id_ruang']; ?>" class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $ruang['id_ruang']; ?>" class="btn btn-danger btn-sm" 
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