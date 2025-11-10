<?php
require_once('config/database.php');

try {
    $stmt_products = $pdo->query("SELECT * FROM tbl_products ORDER BY nama_product ASC");
    $product_list = $stmt_products->fetchAll();
} catch (PDOException $e) { 
    $error_products = "Gagal mengambil data produk: " . $e->getMessage(); 
}

try {
    $stmt_hardware = $pdo->query("SELECT * FROM tbl_hardware ORDER BY nama_hardware ASC");
    $hardware_list = $stmt_hardware->fetchAll();
} catch (PDOException $e) { 
    $error_hardware = "Gagal mengambil data perangkat: " . $e->getMessage(); 
}

$page_title = 'Riset & Fasilitas - InLET Lab';
require_once('templates/header.php');
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Produk & Riset Unggulan</h2>
    <p class="text-center lead">Menampilkan hasil penelitian dan produk pengembangan seperti VIAT-map dan Codeasy.</p>

    <?php if (isset($error_products)): ?>
        <div class="alert alert-danger"><?php echo $error_products; ?></div>
    <?php elseif (empty($product_list)): ?>
        <div class="alert alert-info">Belum ada data produk.</div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($product_list as $product): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="uploads/product/<?php echo htmlspecialchars($product['gambar_product']); ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($product['nama_product']); ?>"
                             style="height: 200px; object-fit: cover; background-color: #eee;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['nama_product']); ?></h5>
                            <p class="card-text flex-grow-1">
                                <?php echo nl2br(htmlspecialchars($product['deskripsi'])); ?>
                            </p>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <?php if (!empty($product['link_product'])): ?>
                                <a href="<?php echo htmlspecialchars($product['link_product']); ?>" class="btn btn-outline-primary" target="_blank" rel="noopener">
                                    Kunjungi Produk
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <hr class="my-5">
    
    <h2 class="text-center mb-4">Perangkat Laboratorium</h2>
    <p class="text-center lead">Fasilitas dan perangkat keras yang kami gunakan untuk riset, seperti EEG/OpenBCI.</p>
    
    <?php if (isset($error_hardware)): ?>
        <div class="alert alert-danger"><?php echo $error_hardware; ?></div>
    <?php elseif (empty($hardware_list)): ?>
        <div class="alert alert-info">Belum ada data perangkat.</div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($hardware_list as $hardware): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="uploads/hardware/<?php echo htmlspecialchars($hardware['gambar_hardware']); ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($hardware['nama_hardware']); ?>"
                             style="height: 200px; object-fit: cover; background-color: #eee;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($hardware['nama_hardware']); ?></h5>
                            <p class="card-text">
                                <?php echo nl2br(htmlspecialchars($hardware['deskripsi'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
require_once('templates/footer.php');
?>