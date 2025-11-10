<?php
$page_title = 'Kelola Perangkat Lab';
require_once('../templates/admin_header.php');
require_once('../config/database.php');

$upload_dir = '../uploads/hardware/';

$hardware_to_edit = null; 
$error_message = '';
$success_message = '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT gambar_hardware FROM tbl_hardware WHERE id_hardware = :id");
        $stmt->execute([':id' => $id_to_delete]);
        $gambar = $stmt->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM tbl_hardware WHERE id_hardware = :id");
        $stmt->execute([':id' => $id_to_delete]);

        if ($gambar && file_exists($upload_dir . $gambar)) {
            unlink($upload_dir . $gambar);
        }
        $success_message = "Perangkat berhasil dihapus.";
    } catch (PDOException $e) {
        $error_message = "Gagal menghapus perangkat: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    $id_hardware = $_POST['id_hardware'] ?? null;
    $nama_hardware = $_POST['nama_hardware'];
    $deskripsi = $_POST['deskripsi'];
    
    $nama_file_gambar = $_POST['gambar_lama'] ?? ''; 

    if (isset($_FILES['gambar_hardware']) && $_FILES['gambar_hardware']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['gambar_hardware'];
        $file_name = time() . '_' . basename($file['name']); 
        $target_file = $upload_dir . $file_name;
        
        $imageType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $nama_file_gambar = $file_name;
                if ($id_hardware && !empty($_POST['gambar_lama']) && file_exists($upload_dir . $_POST['gambar_lama'])) {
                    if ($_POST['gambar_lama'] != $file_name) {
                        unlink($upload_dir . $_POST['gambar_lama']);
                    }
                }
            } else {
                $error_message = "Gagal mengunggah file gambar.";
            }
        } else {
            $error_message = "Hanya file JPG, JPEG, PNG, & GIF yang diizinkan.";
        }
    }

    if (empty($error_message)) {
        try {
            if (empty($id_hardware)) {
                // A. Query CREATE (Tambah Baru)
                $sql = "INSERT INTO tbl_hardware (nama_hardware, deskripsi, gambar_hardware) 
                        VALUES (:nama, :deskripsi, :gambar)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_hardware,
                    ':deskripsi' => $deskripsi,
                    ':gambar' => $nama_file_gambar
                ]);
                $success_message = "Perangkat baru berhasil ditambahkan.";
            } else {
                // B. Query UPDATE (Perbarui)
                $sql = "UPDATE tbl_hardware SET 
                            nama_hardware = :nama, 
                            deskripsi = :deskripsi, 
                            gambar_hardware = :gambar 
                        WHERE id_hardware = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_hardware,
                    ':deskripsi' => $deskripsi,
                    ':gambar' => $nama_file_gambar,
                    ':id' => $id_hardware
                ]);
                $success_message = "Data perangkat berhasil diperbarui.";
            }
        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_hardware WHERE id_hardware = :id");
        $stmt->execute([':id' => $id_to_edit]);
        $hardware_to_edit = $stmt->fetch();
    } catch (PDOException $e) {
        $error_message = "Gagal mengambil data: " . $e->getMessage();
    }
}
try {
    $stmt = $pdo->query("SELECT * FROM tbl_hardware ORDER BY nama_hardware ASC");
    $all_hardware = $stmt->fetchAll(); 
} catch (PDOException $e) {
    $error_message = "Gagal mengambil daftar perangkat: " . $e->getMessage();
}

?>

<div class="container" style="padding-top: 70px;">
    <h2>Kelola Perangkat Lab</h2>
    <p>Tambah, edit, atau hapus data perangkat lab .</p>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5><?php echo $hardware_to_edit ? 'Edit Perangkat' : 'Tambah Perangkat Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="manage_hardware.php" enctype="multipart/form-data">
                <input type="hidden" name="id_hardware" value="<?php echo $hardware_to_edit['id_hardware'] ?? ''; ?>">
                <input type="hidden" name="gambar_lama" value="<?php echo $hardware_to_edit['gambar_hardware'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label for="nama_hardware" class="form-label">Nama Perangkat</label>
                    <input type="text" class="form-control" id="nama_hardware" name="nama_hardware" 
                           value="<?php echo htmlspecialchars($hardware_to_edit['nama_hardware'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($hardware_to_edit['deskripsi'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="gambar_hardware" class="form-label">Gambar Perangkat</label>
                    <input class="form-control" type="file" id="gambar_hardware" name="gambar_hardware" accept="image/*">
                    <?php if (isset($hardware_to_edit['gambar_hardware']) && $hardware_to_edit['gambar_hardware']): ?>
                        <div class="mt-2">
                            <small>Gambar saat ini:</small><br>
                            <img src="<?php echo $upload_dir . htmlspecialchars($hardware_to_edit['gambar_hardware']); ?>" height="100">
                        </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                <?php if ($hardware_to_edit): ?>
                    <a href="manage_hardware.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Daftar Perangkat Saat Ini</h5>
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_hardware)): ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($all_hardware as $hardware): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="<?php echo $upload_dir . htmlspecialchars($hardware['gambar_hardware']); ?>" 
                                             height="50" alt="">
                                    </td>
                                    <td><?php echo htmlspecialchars($hardware['nama_hardware']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($hardware['deskripsi'], 0, 100)) . '...'; ?></td>
                                    
                                    <td>
                                        <a href="?action=edit&id=<?php echo $hardware['id_hardware']; ?>" class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $hardware['id_hardware']; ?>" class="btn btn-danger btn-sm" 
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