<?php
require_once('config/database.php');

try {
    $stmt = $pdo->query("SELECT * FROM tbl_partners ORDER BY nama_partner ASC");
    $partner_list = $stmt->fetchAll();
} catch (PDOException $e) { 
    $error = "Gagal mengambil data mitra: " . $e->getMessage(); 
}

$page_title = 'Mitra Kolaborasi - InLET Lab';
require_once('templates/header.php');
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Mitra Industri & Institusi</h2>
    <p class="text-center lead">Kami menjalin kolaborasi riset dan pengembangan dengan berbagai mitra industri dan institusi akademik terkemuka.</p>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php elseif (empty($partner_list)): ?>
        <div class="alert alert-info">Belum ada data mitra yang ditambahkan.</div>
    <?php else: ?>
        
        <div class="row row-cols-2 row-cols-md-4 g-4 justify-content-center">
            
            <?php foreach ($partner_list as $partner): ?>
                <div class="col">
                    <div class="card h-100 text-center shadow-sm border-0">
                        <a href="<?php echo htmlspecialchars($partner['link_partner']); ?>" target="_blank" rel="noopener" class="text-decoration-none text-dark">
                            <img src="uploads/partners/<?php echo htmlspecialchars($partner['logo_partner']); ?>" 
                                 class="card-img-top p-4" 
                                 alt="<?php echo htmlspecialchars($partner['nama_partner']); ?>"
                                 style="height: 150px; object-fit: contain;">
                            <div class="card-body py-2">
                                <h6 class="card-title"><?php echo htmlspecialchars($partner['nama_partner']); ?></h6>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
            
        </div>
    <?php endif; ?>
</div>

<?php
require_once('templates/footer.php');
?>