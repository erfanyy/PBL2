<?php
require_once('config/database.php');

try {
    $stmt = $pdo->query("SELECT * FROM tbl_staff ORDER BY nama_staff ASC");
    $staff_list = $stmt->fetchAll();
} catch (PDOException $e) { $error = "Gagal mengambil data anggota: " . $e->getMessage(); }

$page_title = 'Anggota Lab - InLET';
require_once('templates/header.php');
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Anggota Laboratorium InLET</h2>
    <p class="text-center lead">Anggota lab kami terdiri dari 7 dosen dan peneliti yang berdedikasi.</p>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php elseif (empty($staff_list)): ?>
        <div class="alert alert-info">Belum ada data anggota.</div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($staff_list as $staff): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="uploads/staff/<?php echo htmlspecialchars($staff['foto_staff']); ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($staff['nama_staff']); ?>"
                             style="height: 300px; object-fit: cover; background-color: #eee;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($staff['nama_staff']); ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($staff['jabatan']); ?></h6>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($staff['bio'])); ?></p>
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