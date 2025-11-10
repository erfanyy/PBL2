<?php

$page_title = 'Kelola Berita Lab';
require_once('../templates/admin_header.php');
require_once('../config/database.php');
$upload_dir = '../uploads/berita/';
$berita_to_edit = null;
$error_message = '';
$success_message = '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT gambar_berita FROM tbl_berita WHERE id_berita = :id");
        $stmt->execute([':id' => $id_to_delete]);
        $gambar = $stmt->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM tbl_berita WHERE id_berita = :id");
        $stmt->execute([':id' => $id_to_delete]);

        if ($gambar && file_exists($upload_dir . $gambar)) {
            unlink($upload_dir . $gambar);
        }
        $success_message = "Berita berhasil dihapus.";
    } catch (PDOException $e) {
        $error_message = "Gagal menghapus berita: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    $id_berita = $_POST['id_berita'] ?? null;
    $judul_berita = $_POST['judul_berita'];
    $isi_berita = $_POST['isi_berita'];

    $nama_file_gambar = $_POST['gambar_lama'] ?? ''; 

    if (isset($_FILES['gambar_berita']) && $_FILES['gambar_berita']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['gambar_berita'];
        $file_name = time() . '_' . basename($file['name']); 
        $target_file = $upload_dir . $file_name;
        
        $imageType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $nama_file_gambar = $file_name;
                
                if ($id_berita && !empty($_POST['gambar_lama']) && file_exists($upload_dir . $_POST['gambar_lama'])) {
                    if ($_POST['gambar_lama'] != $file_name) {
                        unlink($upload_dir . $_POST['gambar_lama']);
                    }
                }
            } else { $error_message = "Gagal mengunggah file gambar."; }
        } else { $error_message = "Hanya file JPG, JPEG, PNG, & GIF yang diizinkan."; }
    }

    if (empty($error_message)) {
        try {
            if (empty($id_berita)) {
                $sql = "INSERT INTO tbl_berita (judul_berita, isi_berita, gambar_berita) 
                        VALUES (:judul, :isi, :gambar)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':judul' => $judul_berita,
                    ':isi' => $isi_berita,
                    ':gambar' => $nama_file_gambar
                ]);
                $success_message = "Berita baru berhasil ditambahkan.";
            } else {
                $sql = "UPDATE tbl_berita SET 
                            judul_berita = :judul, 
                            isi_berita = :isi, 
                            gambar_berita = :gambar
                        WHERE id_berita = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':judul' => $judul_berita,
                    ':isi' => $isi_berita,
                    ':gambar' => $nama_file_gambar,
                    ':id' => $id_berita
                ]);
                $success_message = "Data berita berhasil diperbarui.";
            }
        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_berita WHERE id_berita = :id");
        $stmt->execute([':id' => $id_to_edit]);
        $berita_to_edit = $stmt->fetch();
    } catch (PDOException $e) {
        $error_message = "Gagal mengambil data: " . $e->getMessage();
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM tbl_berita ORDER BY tanggal_posting DESC");
    $all_berita = $stmt->fetchAll(); 
} catch (PDOException $e) {
    $error_message = "Gagal mengambil daftar berita: " . $e->getMessage();
}
?>
<div class="container" style="padding-top: 70px;">
    <h2>Kelola Berita Lab</h2>
    <p>Tambah, edit, atau hapus data berita dan pengumuman lab.</p>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5><?php echo $berita_to_edit ? 'Edit Berita' : 'Tambah Berita Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="manage_berita.php" enctype="multipart/form-data">
                <input type="hidden" name="id_berita" value="<?php echo $berita_to_edit['id_berita'] ?? ''; ?>">
                <input type="hidden" name="gambar_lama" value="<?php echo $berita_to_edit['gambar_berita'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label for="judul_berita" class="form-label">Judul Berita</label>
                    <input type="text" class="form-control" id="judul_berita" name="judul_berita" 
                           value="<?php echo htmlspecialchars($berita_to_edit['judul_berita'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="isi_berita" class="form-label">Isi Berita</label>
                    <textarea class="form-control" id="isi_berita" name="isi_berita" rows="5"><?php echo htmlspecialchars($berita_to_edit['isi_berita'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="gambar_berita" class="form-label">Gambar Berita</label>
                    <input class="form-control" type="file" id="gambar_berita" name="gambar_berita" accept="image/*">
                    <?php if (isset($berita_to_edit['gambar_berita']) && $berita_to_edit['gambar_berita']): ?>
                        <div class="mt-2">
                            <small>Gambar saat ini:</small><br>
                            <img src="<?php echo $upload_dir . htmlspecialchars($berita_to_edit['gambar_berita']); ?>" height="100">
                        </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                <?php if ($berita_to_edit): ?>
                    <a href="manage_berita.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Daftar Berita Saat Ini</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Judul Berita</th>
                            <th>Isi Berita</th>
                            <th>Tanggal Posting</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_berita)): ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($all_berita as $berita): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="<?php echo $upload_dir . htmlspecialchars($berita['gambar_berita']); ?>" 
                                             height="50" alt="">
                                    </td>
                                    <td><?php echo htmlspecialchars($berita['judul_berita']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($berita['isi_berita'], 0, 100)) . '...'; ?></td>
                                    
                                    <td><?php echo (new DateTime($berita['tanggal_posting']))->format('d M Y, H:i'); ?></td>
                                    
                                    <td>
                                        <a href="?action=edit&id=<?php echo $berita['id_berita']; ?>" class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $berita['id_berita']; ?>" class="btn btn-danger btn-sm" 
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