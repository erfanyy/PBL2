<?php
require_once('config/database.php');

try {
    $stmt = $pdo->query("SELECT * FROM tbl_berita ORDER BY tanggal_posting DESC");
    $berita_list = $stmt->fetchAll();
} catch (PDOException $e) { 
    $error = "Gagal mengambil data berita: " . $e->getMessage(); 
}

$page_title = 'Berita & Pengumuman - InLET Lab';
require_once('templates/header.php');
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Berita & Pengumuman</h2>
    <p class="text-center lead">Informasi terkini tentang aktivitas, prestasi, dan kegiatan di Laboratorium InLET.</p>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php elseif (empty($berita_list)): ?>
        <div class="alert alert-info">Belum ada berita yang dipublikasikan.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($berita_list as $berita): ?>
            <div class="col-md-12">
                <div class="card shadow-sm border-0 mb-3">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="uploads/berita/<?php echo htmlspecialchars($berita['gambar_berita']); ?>" 
                                 class="img-fluid rounded-start" 
                                 alt="<?php echo htmlspecialchars($berita['judul_berita']); ?>" 
                                 style="height: 100%; object-fit: cover; min-height: 200px; background-color: #eee;">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($berita['judul_berita']); ?></h5>
                                <p class="card-text text-muted">
                                    <small>Diposting pada: <?php echo (new DateTime($berita['tanggal_posting']))->format('d F Y'); ?></small>
                                </p>
                                <p class="card-text">
                                    <?php echo nl2br(htmlspecialchars(substr($berita['isi_berita'], 0, 300))) . '...'; ?>
                                </p>
                                </div>
                        </div>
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