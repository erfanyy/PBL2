<?php
$page_title = 'Kelola Anggota Lab';
require_once('../templates/admin_header.php');
require_once('../config/database.php');

$upload_dir = '../uploads/staff/';

$staff_to_edit = null;
$error_message = '';
$success_message = '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT foto_staff FROM tbl_staff WHERE id_staff = :id");
        $stmt->execute([':id' => $id_to_delete]);
        $foto = $stmt->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM tbl_staff WHERE id_staff = :id");
        $stmt->execute([':id' => $id_to_delete]);

        if ($foto && file_exists($upload_dir . $foto)) {
            unlink($upload_dir . $foto);
        }
        $success_message = "Anggota berhasil dihapus.";
    } catch (PDOException $e) {
        $error_message = "Gagal menghapus anggota: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    $id_staff = $_POST['id_staff'] ?: null; 
    $nama_staff = $_POST['nama_staff'];
    $jabatan = $_POST['jabatan'];
    $bio = $_POST['bio'];
    $nama_file_foto = $_POST['foto_lama'] ?? '';

    if (isset($_FILES['foto_staff']) && $_FILES['foto_staff']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['foto_staff'];
        $file_name = time() . '_' . basename($file['name']); 
        $target_file = $upload_dir . $file_name;
        
        $imageType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $nama_file_foto = $file_name;
                if ($id_staff && !empty($_POST['foto_lama']) && file_exists($upload_dir . $_POST['foto_lama'])) {
                    unlink($upload_dir . $_POST['foto_lama']);
                }
            } else { $error_message = "Gagal mengunggah file foto."; }
        } else { $error_message = "Hanya file JPG, JPEG, PNG, & GIF yang diizinkan."; }
    }

    if (empty($error_message)) {
        try {
            if (!$id_staff) {
                $sql = "INSERT INTO tbl_staff (nama_staff, jabatan, bio, foto_staff) 
                        VALUES (:nama, :jabatan, :bio, :foto)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':nama' => $nama_staff, ':jabatan' => $jabatan, ':bio' => $bio, ':foto' => $nama_file_foto]);
                $success_message = "Anggota baru berhasil ditambahkan.";
            } else {
                $sql = "UPDATE tbl_staff SET nama_staff = :nama, jabatan = :jabatan, 
                            bio = :bio, foto_staff = :foto WHERE id_staff = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':nama' => $nama_staff, ':jabatan' => $jabatan, ':bio' => $bio, ':foto' => $nama_file_foto, ':id' => $id_staff]);
                $success_message = "Data anggota berhasil diperbarui.";
            }
        } catch (PDOException $e) { $error_message = "Gagal menyimpan data: " . $e->getMessage(); }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_staff WHERE id_staff = :id");
        $stmt->execute([':id' => $_GET['id']]);
        $staff_to_edit = $stmt->fetch();
    } catch (PDOException $e) { $error_message = "Gagal mengambil data: " . $e->getMessage(); }
}

try {
    $stmt = $pdo->query("SELECT * FROM tbl_staff ORDER BY nama_staff ASC");
    $all_staff = $stmt->fetchAll();
} catch (PDOException $e) { $error_message = "Gagal mengambil daftar anggota: " . $e->getMessage(); }
?>

<div class="container" style="padding-top: 70px;">
    <h2>Kelola Anggota Lab (Staff)</h2>
    <p>Tambah, edit, atau hapus data 7 dosen anggota lab InLET.</p>

    <?php if ($error_message): ?><div class="alert alert-danger"><?php echo $error_message; ?></div><?php endif; ?>
    <?php if ($success_message): ?><div class="alert alert-success"><?php echo $success_message; ?></div><?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5><?php echo $staff_to_edit ? 'Edit Anggota' : 'Tambah Anggota Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="manage_staff.php" enctype="multipart/form-data">
                <input type="hidden" name="id_staff" value="<?php echo $staff_to_edit['id_staff'] ?? ''; ?>">
                <input type="hidden" name="foto_lama" value="<?php echo $staff_to_edit['foto_staff'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label for="nama_staff" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_staff" name="nama_staff" value="<?php echo htmlspecialchars($staff_to_edit['nama_staff'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="jabatan" class="form-label">Jabatan (cth: Kepala Lab, Peneliti)</label>
                    <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo htmlspecialchars($staff_to_edit['jabatan'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label for="bio" class="form-label">Bio Singkat</label>
                    <textarea class="form-control" id="bio" name="bio" rows="3"><?php echo htmlspecialchars($staff_to_edit['bio'] ?? ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="foto_staff" class="form-label">Foto</label>
                    <input class="form-control" type="file" id="foto_staff" name="foto_staff" accept="image/*">
                    <?php if (!empty($staff_to_edit['foto_staff'])): ?>
                        <div class="mt-2"><small>Foto saat ini: <img src="<?php echo $upload_dir . htmlspecialchars($staff_to_edit['foto_staff']); ?>" height="100"></small></div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                <?php if ($staff_to_edit): ?>
                    <a href="manage_staff.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Daftar Anggota Saat Ini</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th> <th>Foto</th> <th>Nama</th> <th>Jabatan</th> <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_staff)): ?>
                            <tr><td colspan="5" class="text-center">Belum ada data.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($all_staff as $staff): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><img src="<?php echo $upload_dir . htmlspecialchars($staff['foto_staff']); ?>" height="50" alt=""></td>
                                    <td><?php echo htmlspecialchars($staff['nama_staff']); ?></td>
                                    <td><?php echo htmlspecialchars($staff['jabatan']); ?></td>
                                    <td>
                                        <a href="?action=edit&id=<?php echo $staff['id_staff']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                                        <a href="?action=delete&id=<?php echo $staff['id_staff']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');"><i class="bi bi-trash></i></a>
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