<?php
$page_title = 'Kelola Video YouTube';
require_once('../templates/admin_header.php');
require_once('../config/database.php');


$link_to_edit = null; 
$error_message = '';
$success_message = '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM tbl_youtube_links WHERE id_link = :id");
        $stmt->execute([':id' => $id_to_delete]);
        
        $success_message = "Link video berhasil dihapus.";
    } catch (PDOException $e) {
        $error_message = "Gagal menghapus link: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    $id_link = $_POST['id_link'] ?? null;
    $judul_video = $_POST['judul_video'];
    $deskripsi = $_POST['deskripsi'];
    $kode_embed = $_POST['kode_embed']; 

    if (empty($error_message)) { 
        try {
            if (empty($id_link)) {
                $sql = "INSERT INTO tbl_youtube_links (judul_video, deskripsi, kode_embed) 
                        VALUES (:judul, :deskripsi, :kode)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':judul' => $judul_video,
                    ':deskripsi' => $deskripsi, 
                    ':kode' => $kode_embed
                ]);
                $success_message = "Link video baru berhasil ditambahkan.";
            } else {
                $sql = "UPDATE tbl_youtube_links SET 
                            judul_video = :judul, 
                            deskripsi = :deskripsi,
                            kode_embed = :kode 
                        WHERE id_link = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':judul' => $judul_video,
                    ':deskripsi' => $deskripsi,
                    ':kode' => $kode_embed,
                    ':id' => $id_link
                ]);
                $success_message = "Data video berhasil diperbarui.";
            }
        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_youtube_links WHERE id_link = :id");
        $stmt->execute([':id' => $id_to_edit]);
        $link_to_edit = $stmt->fetch(); 
    } catch (PDOException $e) {
        $error_message = "Gagal mengambil data: " . $e->getMessage();
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM tbl_youtube_links ORDER BY judul_video ASC");
    $all_links = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Gagal mengambil daftar video: " . $e->getMessage();
}

?>

<div class="container" style="padding-top: 70px;">
    <h2>Kelola Video Galeri (YouTube)</h2>
    <p>Tambah, edit, atau hapus link video yang akan ditampilkan di galeri.</p>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5><?php echo $link_to_edit ? 'Edit Link Video' : 'Tambah Link Video Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="manage_links.php">
                <input type="hidden" name="id_link" value="<?php echo $link_to_edit['id_link'] ?? ''; ?>">
                <div class="mb-3">
                    <label for="judul_video" class="form-label">Judul Video</label>
                    <input type="text" class="form-control" id="judul_video" name="judul_video" 
                           value="<?php echo htmlspecialchars($link_to_edit['judul_video'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($link_to_edit['deskripsi'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="kode_embed" class="form-label">Kode Embed YouTube</label>
                    <input type="text" class="form-control" id="kode_embed" name="kode_embed" 
                           placeholder="Cth: dQw4w9WgXcQ"
                           value="<?php echo htmlspecialchars($link_to_edit['kode_embed'] ?? ''); ?>" required>
                    <small class="form-text text-muted">Hanya masukkan kodenya saja. Contoh: dari link <code>https://www.youtube.com/watch?v=<b>dQw4w9WgXcQ</b></code>, masukkan <b>dQw4w9WgXcQ</b></small>
                </div>
                
                <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                <?php if ($link_to_edit): ?>
                    <a href="manage_links.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Daftar Video Saat Ini</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Video</th>
                            <th>Deskripsi</th>
                            <th>Kode Embed</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_links)): ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($all_links as $link): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($link['judul_video']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($link['deskripsi'], 0, 100)) . '...'; ?></td>
                                    <td><?php echo htmlspecialchars($link['kode_embed']); ?></td>
                                    <td>
                                        <a href="?action=edit&id=<?php echo $link['id_link']; ?>" class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $link['id_link']; ?>" class="btn btn-danger btn-sm" 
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