<?php
require_once('config/database.php');

try {
    $stmt = $pdo->query("SELECT * FROM tbl_pilars ORDER BY nama_pilar ASC");
    $pilars_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Gagal mengambil data pilar: " . $e->getMessage();
}

$page_title = 'Tentang Kami - InLET Lab';
require_once('templates/header.php');
?>

<h2 class="text-center mb-4">Tentang Laboratorium InLET</h2>
<p class="text-center lead">Pengembangan sistem pembelajaran cerdas berbasis AI, analitik pembelajaran, dan teknologi pendidikan yang adaptif.</p>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php else: ?>
    
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php if (empty($pilars_list)): ?>
            <p class="text-center">Belum ada data anggota. Silakan Admin menambahkannya di panel admin.</p>
        <?php else: ?>
            <?php foreach ($pilars_list as $pilar): ?>
                <div class="col">
                    <div class="card h-100">
                        <img src="uploads/pilars/<?php echo htmlspecialchars($pilar['gambar_pilar']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($pilar['nama_pilar']); ?>" 
                             style="height: 300px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($pilar['nama_pilar']); ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($pilar['deskripsi']); ?></h6>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

<?php endif; ?>

<?php
require_once('templates/footer.php');
?>