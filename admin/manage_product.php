<?php
$page_title = 'Kelola Produk Lab';
require_once('../templates/admin_header.php');
require_once('../config/database.php');

$upload_dir = '../uploads/product/';

$product_to_edit = null;
$error_message = '';
$success_message = '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT gambar_product FROM tbl_products WHERE id_product = :id");
        $stmt->execute([':id' => $id_to_delete]);
        $gambar = $stmt->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM tbl_products WHERE id_product = :id");
        $stmt->execute([':id' => $id_to_delete]);

        if ($gambar && file_exists($upload_dir . $gambar)) {
            unlink($upload_dir . $gambar);
        }
        $success_message = "Produk berhasil dihapus.";
    } catch (PDOException $e) {
        $error_message = "Gagal menghapus produk: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    $id_product = $_POST['id_product'] ?? null;
    $nama_product = $_POST['nama_product'];
    $deskripsi = $_POST['deskripsi'];
    $link_product = $_POST['link_product']; 
    
    $nama_file_gambar = $_POST['gambar_lama'] ?? ''; 

    if (isset($_FILES['gambar_product']) && $_FILES['gambar_product']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['gambar_product'];
        $file_name = time() . '_' . basename($file['name']); 
        $target_file = $upload_dir . $file_name;
        
        $imageType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $nama_file_gambar = $file_name;
                
                if ($id_product && !empty($_POST['gambar_lama']) && file_exists($upload_dir . $_POST['gambar_lama'])) {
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
            if (empty($id_product)) {
                $sql = "INSERT INTO tbl_products (nama_product, deskripsi, gambar_product, link_product) 
                        VALUES (:nama, :deskripsi, :gambar, :link)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_product,
                    ':deskripsi' => $deskripsi,
                    ':gambar' => $nama_file_gambar, 
                    ':link' => $link_product
                ]);
                $success_message = "Produk baru berhasil ditambahkan.";
            } else {
                $sql = "UPDATE tbl_products SET 
                            nama_product = :nama, 
                            deskripsi = :deskripsi, 
                            gambar_product = :gambar,
                            link_product = :link 
                        WHERE id_product = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama_product,
                    ':deskripsi' => $deskripsi,
                    ':gambar' => $nama_file_gambar,
                    ':link' => $link_product,
                    ':id' => $id_product
                ]);
                $success_message = "Data produk berhasil diperbarui.";
            }
        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_products WHERE id_product = :id");
        $stmt->execute([':id' => $id_to_edit]);
        $product_to_edit = $stmt->fetch();
    } catch (PDOException $e) {
        $error_message = "Gagal mengambil data: " . $e->getMessage();
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM tbl_products ORDER BY nama_product ASC");
    $all_products = $stmt->fetchAll(); 
} catch (PDOException $e) {
    $error_message = "Gagal mengambil daftar produk: " . $e->getMessage();
}

?>

<div class="container" style="padding-top: 70px;">
    <h2>Kelola Produk Lab</h2>
    <p>Tambah, edit, atau hapus data produk lab (cth: VIAT-map, Codeasy).</p>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5><?php echo $product_to_edit ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="manage_product.php" enctype="multipart/form-data">
                <input type="hidden" name="id_product" value="<?php echo $product_to_edit['id_product'] ?? ''; ?>">
                <input type="hidden" name="gambar_lama" value="<?php echo $product_to_edit['gambar_product'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label for="nama_product" class="form-label">Nama Produk</label>
                    <input type="text" class="form-control" id="nama_product" name="nama_product" 
                           value="<?php echo htmlspecialchars($product_to_edit['nama_product'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($product_to_edit['deskripsi'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="link_product" class="form-label">Link Eksternal (URL)</label>
                    <input type="url" class="form-control" id="link_product" name="link_product" 
                           placeholder="https://contoh.com/produk"
                           value="<?php echo htmlspecialchars($product_to_edit['link_product'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="gambar_product" class="form-label">Gambar Produk</label>
                    <input class="form-control" type="file" id="gambar_product" name="gambar_product" accept="image/*">
                    <?php if (isset($product_to_edit['gambar_product']) && $product_to_edit['gambar_product']): ?>
                        <div class="mt-2">
                            <small>Gambar saat ini:</small><br>
                            <img src="<?php echo $upload_dir . htmlspecialchars($product_to_edit['gambar_product']); ?>" height="100">
                        </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                <?php if ($product_to_edit): ?>
                    <a href="manage_product.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Daftar Produk Saat Ini</h5>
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
                            <th>Link</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($all_products)): ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($all_products as $product): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="<?php echo $upload_dir . htmlspecialchars($product['gambar_product']); ?>" 
                                             height="50" alt="">
                                    </td>
                                    <td><?php echo htmlspecialchars($product['nama_product']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($product['deskripsi'], 0, 100)) . '...'; ?></td>
                                    
                                    <td>
                                        <a href="<?php echo htmlspecialchars($product['link_product']); ?>" target="_blank" rel="noopener">
                                            Kunjungi Link
                                        </a>
                                    </td>
                                    
                                    <td>
                                        <a href="?action=edit&id=<?php echo $product['id_product']; ?>" class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $product['id_product']; ?>" class="btn btn-danger btn-sm" 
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