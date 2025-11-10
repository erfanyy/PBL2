<?php

$page_title = 'Kelola Mitra Kolaborasi';
require_once('../templates/admin_header.php');
require_once('../config/database.php');

$upload_dir = '../uploads/partners/';

$partner_to_edit = null; 
$error_message = '';
$success_message = '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT logo_partner FROM tbl_partners WHERE id_partner = :id");
        $stmt->execute([':id' => $id_to_delete]);
        $gambar = $stmt->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM tbl_partners WHERE id_partner = :id");
        $stmt->execute([':id' => $id_to_delete]);

        if ($gambar && file_exists($upload_dir . $gambar)) {
            unlink($upload_dir . $gambar);
        }
        $success_message = "Mitra berhasil dihapus.";
    } catch (PDOException $e) {
        $error_message = "Gagal menghapus mitra: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    $id_partner = $_POST['id_partner'] ?? null;
    $nama_partner = $_POST['nama_partner'];
    $link_partner = $_POST['link_partner']; 
    
    $nama_file_gambar = $_POST['logo_lama'] ?? ''; 

    if (isset($_FILES['logo_partner']) && $_FILES['logo_partner']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['logo_partner'];
        $file_name = time() . '_' . basename($file['name']); 
        $target_file = $upload_dir . $file_name;
        
        $imageType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageType, ['jpg', 'jpeg', 'png', 'gif', 'svg'])) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $nama_file_gambar = $file_name;
                if ($id_partner && !empty($_POST['logo_lama']) && file_exists($upload_dir . $_POST['logo_lama'])) {
                    if ($_POST['logo_lama'] != $file_name) {
                        unlink($upload_dir . $_POST['logo_lama']);
                    }
                }
            } else {
                $error_message = "Gagal mengunggah file logo.";
            }
        } else {
            $error_message = "Hanya file JPG, JPEG, PNG, GIF, & SVG yang diizinkan.";
        }
    }

    if (empty($error_message)) {
        try {
            if (empty($id_partner)) {
                $sql = "INSERT INTO tbl_partners (nama_partner, logo_partner, link_partner) 
                        VALUES (:nama, :logo, :link)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_partner,
                    ':logo' => $nama_file_gambar,
                    ':link' => $link_partner
                ]);
                $success_message = "Mitra baru berhasil ditambahkan.";
            } else {
                $sql = "UPDATE tbl_partners SET 
                            nama_partner = :nama, 
                            logo_partner = :logo,
                            link_partner = :link
                        WHERE id_partner = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_partner,
                    ':logo' => $nama_file_gambar,
                    ':link' => $link_partner,
                    ':id' => $id_partner
                ]);
                $success_message = "Data mitra berhasil diperbarui.";
            }
        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_partners WHERE id_partner = :id");
        $stmt->execute([':id' => $id_to_edit]);
        $partner_to_edit = $stmt->fetch();
    } catch (PDOException $e) {
        $error_message = "Gagal mengambil data: " . $e->getMessage();
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM tbl_partners ORDER BY nama_partner ASC");
    $all_partners = $stmt->fetchAll(); 
} catch (PDOException $e) {
    $error_message = "Gagal mengambil daftar mitra: " . $e->getMessage();
}

?>

<div class="container" style="padding-top: 70px;">
    <h2>Kelola Mitra Kolaborasi</h2>
    <p>Tambah, edit, atau hapus data mitra industri & institusi .</p>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5><?php echo $partner_to_edit ? 'Edit Mitra' : 'Tambah Mitra Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="manage_partners.php" enctype="multipart/form-data">
                <input type="hidden" name="id_partner" value="<?php echo $partner_to_edit['id_partner'] ?? ''; ?>">
                <input type="hidden" name="logo_lama" value="<?php echo $partner_to_edit['logo_partner'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label for="nama_partner" class="form-label">Nama Mitra</label>
                    <input type="text" class="form-control" id="nama_partner" name="nama_partner" 
                           value="<?php echo htmlspecialchars($partner_to_edit['nama_partner'] ?? ''); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="link_partner" class="form-label">Link Website Mitra (URL)</label>
                    <input type="url" class="form-control" id="link_partner" name="link_partner" 
                           placeholder="https://mitra.com"
                           value="<?php echo htmlspecialchars($partner_to_edit['link_partner'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="logo_partner" class="form-label">Logo Mitra</label>
                    <input class="form-control" type="file" id="logo_partner" name="logo_partner" accept="image/*">
                    <?php if (isset($partner_to_edit['logo_partner']) && $partner_to_edit['logo_partner']): ?>
                        <div class="mt-2">
                            <small>Logo saat ini:</small><br>
                            <img src="<?php echo $upload_dir . htmlspecialchars($partner_to_edit['logo_partner']); ?>" height="100">
                        </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                <?php if ($partner_to_edit): ?>
                    <a href="manage_partners.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Daftar Mitra Saat Ini</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class.table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Logo</th>
                            <th>Nama Mitra</th>
                            <th>Link Website</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_partners)): ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($all_partners as $partner): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="<?php echo $upload_dir . htmlspecialchars($partner['logo_partner']); ?>" 
                                             height="50" alt="">
                                    </td>
                                    <td><?php echo htmlspecialchars($partner['nama_partner']); ?></td>
                                    
                                    <td>
                                        <a href="<?php echo htmlspecialchars($partner['link_partner']); ?>" target="_blank" rel="noopener">
                                            <?php echo htmlspecialchars($partner['link_partner']); ?>
                                        </a>
                                    </td>
                                    
                                    <td>
                                        <a href="?action=edit&id=<?php echo $partner['id_partner']; ?>" class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $partner['id_partner']; ?>" class="btn btn-danger btn-sm" 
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