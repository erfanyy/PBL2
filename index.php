<?php
require_once('config/database.php');
try {
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $visit_date = date('Y-m-d'); 
    $sql = "INSERT INTO tbl_visitors (ip_address, visit_date) 
            VALUES (:ip, :vdate) 
            ON CONFLICT (ip_address, visit_date) DO NOTHING";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':ip' => $ip_address, ':vdate' => $visit_date]);
    $total_visitors = $pdo->query("SELECT COUNT(*) FROM tbl_visitors")->fetchColumn();
} catch (PDOException $e) {
    error_log("Gagal mencatat/mengambil visitor: " . $e->getMessage());
    $total_visitors = 0;
}

try {
    $total_dosen = $pdo->query("SELECT COUNT(*) FROM tbl_staff")->fetchColumn();
    $total_pilar = $pdo->query("SELECT COUNT(*) FROM tbl_pilars")->fetchColumn();
    $total_product = $pdo->query("SELECT COUNT(*) FROM tbl_products")->fetchColumn();
    $total_publications = 150; 

    $staff = $pdo->query("SELECT * FROM tbl_staff ORDER BY nama_staff ASC LIMIT 8")->fetchAll();
    $product = $pdo->query("SELECT * FROM tbl_products ORDER BY id_product ASC LIMIT 6")->fetchAll();
    $pilar = $pdo->query("SELECT * FROM tbl_pilars LIMIT 4")->fetchAll();
    $news = $pdo->query("SELECT * FROM tbl_berita ORDER BY tanggal_posting DESC LIMIT 4")->fetchAll();
    $partner = $pdo->query("SELECT * FROM tbl_partners LIMIT 12")->fetchAll();
    $videos = $pdo->query("SELECT * FROM tbl_youtube_links ORDER BY id_link DESC LIMIT 4")->fetchAll();


} catch (PDOException $e) {
    $staff = $product = $pilar = $news = $partner = $videos = $gallery = [];
    $total_dosen = $total_pilar = $total_product = 0;
    $total_publications = "N/A";
    $error = "Gagal mengambil data dari database: " . $e->getMessage();
}

$page_title = 'Beranda - InLET Lab';
require_once('templates/header.php'); 
?>

<header class="hero-section">
    <div class="container h-100 d-flex flex-column justify-content-center">
        <p class="hero-tagline">Politeknik Negeri Malang</p>
        <h1 class="hero-title">Information and Learning Engineering Technology.</h1>
        <p class="hero-description">
            Pusat riset dan pengembangan teknologi pembelajaran adaptif yang 
            mengintegrasikan data, AI, dan desain berpusat pada manusia.
        </p>
        <div class="hero-buttons">
            <a href="berita.php" class="btn btn-primary-orange">Articles</a>
            <a href="research_product.php" class="btn btn-light-outline">Research</a>
        </div>
    </div>
    <div class="hero-stats">
        <i class="bi bi-eye-fill"></i> Post Views: <?php echo $total_visitors; ?>
    </div>
</header>

<section class="container my-5">
    <div class="row g-4">
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <h2><?php echo $total_dosen; ?></h2>
                <p>Dosen</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <h2><?php echo $total_pilar; ?></h2>
                <p>Bidang Keilmuan</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <h2><?php echo $total_product; ?></h2>
                <p>Products</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <h2><?php echo $total_publications; ?>+</h2>
                <p>Publications</p>
            </div>
        </div>
    </div>
</section>

<section class="container my-5 py-5">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <h2>About InLet</h2>
            <p class="text-muted">Laboratorium Information and Learning Engineering Technology (InLET) adalah pusat keunggulan dalam riset dan pengembangan teknologi pembelajaran yang berdiri di bawah Politeknik Negeri Malang.</p>
            <p class="text-muted">Kami fokus pada pengembangan sistem pembelajaran cerdas berbasis AI, analitik pembelajaran, dan teknologi pendidikan yang adaptif untuk menjawab tantangan pendidikan modern.</p>
            <a href="about.php" class="btn btn-primary-orange">View More</a>
            <a href="research_product.php" class="btn btn-link ms-2">View Products</a>
        </div>
        <div class="col-lg-6 mt-4 mt-lg-0">
            <div class="about-images">
                <img src="uploads/helm.png" alt="Lab Activity 1" class="img-fluid rounded shadow-sm">
                <img src="uploads/helm2.png" alt="Lab Activity 2" class="img-fluid rounded shadow-sm">
                <a href="https://www.youtube.com/watch?v=T7MKlPYiL48" class="about-youtube-link">
                    <i class="bi bi-play-circle-fill"></i>
                    Watch Our Youtube
                </a>
            </div>
        </div>
    </div>
</section>

<section class="container my-5 py-5">
    <h2 class="text-center mb-5">Our Teams</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        <?php foreach ($staff as $member): ?>
        <div class="col">
            <div class="card team-card h-100">
                <img src="uploads/staff/<?php echo htmlspecialchars($member['foto_staff']); ?>" alt="<?php echo htmlspecialchars($member['nama_staff']); ?>">
                <div class="card-body text-center">
                    <h5 class="card-title"><?php echo htmlspecialchars($member['nama_staff']); ?></h5>
                    <p class="card-text text-muted"><?php echo htmlspecialchars($member['jabatan']); ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="bg-light-orange my-5 py-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Products</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($product as $product): ?>
            <div class="col">
                <div class="card product-card h-100">
                    <img src="uploads/product/<?php echo htmlspecialchars($product['gambar_product']); ?>" alt="<?php echo htmlspecialchars($product['nama_product']); ?>">
                    <div class="card-body">
                        <h5><?php echo htmlspecialchars($product['nama_product']); ?></h5>
                        <p><?php echo htmlspecialchars(substr($product['deskripsi'], 0, 50)) . '...'; ?></p>
                        <a href="<?php echo htmlspecialchars($product['link_product']); ?>" target="_blank" rel="noopener">Show Products &rarr;</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="container my-5 py-5">
    <h2 class="text-center mb-5">Our Partner</h2>
    <div class="row row-cols-3 row-cols-md-6 g-4 align-items-center justify-content-center">
        <?php foreach ($partner as $partner): ?>
        <div class="col text-center">
            <a href="<?php echo htmlspecialchars($partner['link_partner']); ?>" target="_blank" rel="noopener">
                <img src="uploads/partners/<?php echo htmlspecialchars($partner['logo_partner']); ?>" alt="<?php echo htmlspecialchars($partner['nama_partner']); ?>" class="partner-logo">
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="bg-light-orange my-5 py-5">
    <div class="container">
        <h2 class="text-center mb-5">Latest News</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <?php foreach ($news as $item): ?>
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <img src="uploads/berita/<?php echo htmlspecialchars($item['gambar_berita']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['judul_berita']); ?>">
                    <div class="card-body">
                        <span class="badge bg-primary-orange-light text-primary-orange mb-2">NEWS</span>
                        <h5 class="card-title"><?php echo htmlspecialchars($item['judul_berita']); ?></h5>
                        <a href="#" class="btn btn-link p-0">Read Article &rarr;</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="container my-5 py-5">
    <h2 class="text-center mb-5">4 Bidang Keilmuan</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        <?php foreach ($pilar as $pilar): ?>
        <div class="col">
            <div class="card pilar-card h-100">
                <div class="card-body">
                    <img src="uploads/pilars/<?php echo htmlspecialchars($pilar['gambar_pilar']); ?>" alt="<?php echo htmlspecialchars($pilar['nama_pilar']); ?>" class="pilar-icon">
                    <h5 class="card-title"><?php echo htmlspecialchars($pilar['nama_pilar']); ?></h5>
                    <p class="text-muted">Ilmu yang dipelajari:</p>
                    <ul class="pilar-list">
                        <?php 
                        $deskripsi_items = explode("\n", trim($pilar['deskripsi']));
                        foreach ($deskripsi_items as $item) {
                            echo "<li>" . htmlspecialchars(trim($item)) . "</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="container my-5 py-5">
    <h2 class="text-center mb-5">Learning Videos</h2>
    <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php foreach ($videos as $video): ?>
        <div class="col">
            <div class="card shadow-sm border-0">
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars($video['kode_embed']); ?>" 
                            title="<?php echo htmlspecialchars($video['judul_video']); ?>" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($video['judul_video']); ?></h5>
                    <p class="card-text text-muted"><?php echo htmlspecialchars($video['deskripsi']); ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="bg-light-orange py-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Location</h2>
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.493963280196!2d112.61339031477909!3d-7.947841994276711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e78827445f1489d%3A0x15091c8906666874!2sPoliteknik%20Negeri%20Malang!5e0!3m2!1sid!2sid!4v1678888888888!5m2!1sid!2sid" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<?php
// Panggil footer
require_once('templates/footer.php');
?>