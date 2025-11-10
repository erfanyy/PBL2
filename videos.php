<?php
require_once('config/database.php');

try {
    $stmt = $pdo->query("SELECT * FROM tbl_youtube_links ORDER BY judul_video ASC");
    $video_list = $stmt->fetchAll();
} catch (PDOException $e) { 
    $error = "Gagal mengambil data video: " . $e->getMessage(); 
}

$page_title = 'Galeri Video - InLET Lab';
require_once('templates/header.php');
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Galeri Aktivitas & Video</h2>
    <p class="text-center lead">Dokumentasi kegiatan, seminar, dan tutorial dari Laboratorium InLET.</p>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php elseif (empty($video_list)): ?>
        <div class="alert alert-info">Belum ada video yang ditambahkan.</div>
    <?php else: ?>
        
        <div class="row row-cols-1 row-cols-md-2 g-4">
            
            <?php foreach ($video_list as $video): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-img-top ratio ratio-16x9">
                            <iframe 
                                src="https://www.youtube.com/embed/<?php echo htmlspecialchars($video['kode_embed']); ?>" 
                                title="<?php echo htmlspecialchars($video['judul_video']); ?>" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($video['judul_video']); ?></h5>
                            <p class="card-text">
                                <?php echo nl2br(htmlspecialchars($video['deskripsi'])); ?>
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