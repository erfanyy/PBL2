<?php

$page_title = 'Kelola Pilar Keilmuan'; 
require_once('../templates/admin_header.php');
require_once('../config/database.php');

$upload_dir = '../uploads/pilars/'; 

$pilar_to_edit = null; 
$error_message = '';
$success_message = '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT gambar_pilar FROM tbl_pilars WHERE id_pilar = :id");
        $stmt->execute([':id' => $id_to_delete]);
        $gambar = $stmt->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM tbl_pilars WHERE id_pilar = :id");
        $stmt->execute([':id' => $id_to_delete]);

        if ($gambar && file_exists($upload_dir . $gambar)) {
            unlink($upload_dir . $gambar);
        }
        $success_message = "Pilar berhasil dihapus.";
    } catch (PDOException $e) {
        $error_message = "Gagal menghapus pilar: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    $id_pilar = $_POST['id_pilar'] ?? null;
    $nama_pilar = $_POST['nama_pilar'];
    $deskripsi = $_POST['deskripsi'];
    $gambar_pilar = $_POST['gambar_pilar'];
    $nama_file_gambar = $_POST['gambar_lama'] ?? ''; 

    if (isset($_FILES['gambar_pilar']) && $_FILES['gambar_pilar']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['gambar_pilar'];
        $file_name = time() . '_' . basename($file['name']);
        $target_file = $upload_dir . $file_name;
        
        $imageType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageType, ['jpg', 'jpeg', 'png', 'gif', 'svg'])) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $nama_file_gambar = $file_name;
                if ($id_pilar && !empty($_POST['gambar_lama']) && file_exists($upload_dir . $_POST['gambar_lama'])) {
                    if ($_POST['gambar_lama'] != $file_name) {
                        unlink($upload_dir . $_POST['gambar_lama']);
                    }
                }
            } else {
                $error_message = "Gagal mengunggah file gambar.";
            }
        } else {
            $error_message = "Hanya file JPG, JPEG, PNG, GIF, atau SVG yang diizinkan.";
        }
    }

    if (empty($error_message)) {
        try {
            if (empty($id_pilar)) {
                $sql = "INSERT INTO tbl_pilars (nama_pilar, deskripsi, gambar_pilar) 
                        VALUES (:nama, :deskripsi, :gambar)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_pilar,
                    ':deskripsi' => $deskripsi,
                    ':gambar' => $nama_file_gambar 
                ]);
                
                $success_message = "Pilar baru berhasil ditambahkan.";
            } else {
                $sql = "UPDATE tbl_pilars SET 
                            nama_pilar = :nama, 
                            deskripsi = :deskripsi, 
                            gambar_pilar = :gambar 
                        WHERE id_pilar = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_pilar,
                    ':deskripsi' => $deskripsi,
                    ':gambar' => $nama_file_gambar,
                    ':id' => $id_pilar
                ]);
                $success_message = "Data pilar berhasil diperbarui.";
            }
        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_pilars WHERE id_pilar = :id");
        $stmt->execute([':id' => $id_to_edit]);
        $pilar_to_edit = $stmt->fetch();
    } catch (PDOException $e) {
        $error_message = "Gagal mengambil data: " . $e->getMessage();
    }
}
try {
    $stmt = $pdo->query("SELECT * FROM tbl_pilars ORDER BY nama_pilar ASC");
    $all_pilars = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Gagal mengambil daftar pilar: " . $e->getMessage();
}

?>

<div class="container" style="padding-top: 70px;">
    <h2>Kelola Pilar Keilmuan</h2>
    <p>Tambah, edit, atau hapus data 4 pilar keilmuan .</p>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5><?php echo $pilar_to_edit ? 'Edit Pilar' : 'Tambah Pilar Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="manage_pillars.php" enctype="multipart/form-data">
                <input type="hidden" name="id_pilar" value="<?php echo $pilar_to_edit['id_pilar'] ?? ''; ?>">
                <input type="hidden" name="gambar_lama" value="<?php echo $pilar_to_edit['gambar_pilar'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label for="nama_pilar" class="form-label">Nama Pilar</label>
                    <input type="text" class="form-control" id="nama_pilar" name="nama_pilar" 
                           value="<?php echo htmlspecialchars($pilar_to_edit['nama_pilar'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($pilar_to_edit['deskripsi'] ?? ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="gambar_pilar" class="form-label">Gambar/Ikon</label>
                    <input class="form-control" type="file" id="gambar_pilar" name="gambar_pilar" accept="image/*">
                    <?php if (isset($pilar_to_edit['gambar_pilar']) && $pilar_to_edit['gambar_pilar']): ?>
                        <div class="mt-2">
                            <small>Gambar saat ini:</small><br>
                            <img src="<?php echo $upload_dir . htmlspecialchars($pilar_to_edit['gambar_pilar']); ?>" height="100">
                        </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                <?php if ($pilar_to_edit): ?>
                    <a href="manage_pillars.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Daftar Pilar Saat Ini</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Nama Pilar</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_pilars)): ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($all_pilars as $pilar): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="<?php echo $upload_dir . htmlspecialchars($pilar['gambar_pilar']); ?>" 
                                             height="50" alt="">
                                    </td>
                                    <td><?php echo htmlspecialchars($pilar['nama_pilar']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($pilar['deskripsi'], 0, 150)) . '...'; ?></td>
                                    <td>
                                        <a href="?action=edit&id=<?php echo $pilar['id_pilar']; ?>" 
                                           class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="?action=delete&id=<?php echo $pilar['id_pilar']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                           <i class="bi bi-trash"></i> Hapus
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