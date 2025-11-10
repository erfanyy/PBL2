<?php
session_start();
require_once('config/database.php');

if (!isset($_SESSION['member_loggedin']) || $_SESSION['member_loggedin'] !== true) {
    header("Location: member_login.php?error=Anda harus login terlebih dahulu.");
    exit;
}

$member_id = $_SESSION['member_id'];
$member_nama = $_SESSION['member_nama'];

try {
    $sql_ruangan = "SELECT b.*, r.nama_ruang 
                    FROM tbl_booking_ruangan b
                    JOIN tbl_ruangan r ON b.id_ruang = r.id_ruang
                    WHERE b.id_member = :member_id
                    ORDER BY b.tgl_mulai_pinjam DESC";
    $stmt_ruangan = $pdo->prepare($sql_ruangan);
    $stmt_ruangan->execute([':member_id' => $member_id]);
    $ruangan_bookings = $stmt_ruangan->fetchAll();

    $sql_alat = "SELECT b.*, a.nama_alat 
                 FROM tbl_booking_alat b
                 JOIN tbl_alat a ON b.id_alat = a.id_alat
                 WHERE b.id_member = :member_id
                 ORDER BY b.tgl_pinjam DESC";
    $stmt_alat = $pdo->prepare($sql_alat);
    $stmt_alat->execute([':member_id' => $member_id]);
    $alat_bookings = $stmt_alat->fetchAll();

} catch (PDOException $e) {
    $error = "Gagal mengambil data booking: " . $e->getMessage();
}

$page_title = 'Dashboard Member';
require_once('templates/header.php'); 
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            
            <h2 class="display-5 fw-bold">Selamat Datang, <?php echo htmlspecialchars($member_nama); ?>!</h2>
            <p class="lead text-muted">Ini adalah halaman dashboard peminjaman Anda. Dari sini Anda dapat mengajukan peminjaman baru dan melihat status peminjaman Anda.</p>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-start mb-4">
                <a href="booking_ruangan.php" class="btn btn-primary btn-lg px-4 me-md-2">
                    <i class="bi bi-calendar-plus"></i> Pinjam Ruangan
                </a>
                <a href="booking_alat.php" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="bi bi-tools"></i> Pinjam Alat
                </a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Status Peminjaman Ruangan Anda</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Ruangan</th>
                                    <th>Waktu Mulai</th>
                                    <th>Waktu Selesai</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($ruangan_bookings)): ?>
                                    <tr><td colspan="4" class="text-center text-muted">Anda belum pernah meminjam ruangan.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($ruangan_bookings as $booking): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($booking['nama_ruang']); ?></td>
                                            <td><?php echo (new DateTime($booking['tgl_mulai_pinjam']))->format('d M Y, H:i'); ?></td>
                                            <td><?php echo (new DateTime($booking['tgl_selesai_pinjam']))->format('d M Y, H:i'); ?></td>
                                            <td>
                                                <?php
                                                $status = $booking['status_booking'];
                                                $badge_class = 'bg-secondary';
                                                if ($status == 'Pending') $badge_class = 'bg-warning text-dark';
                                                if ($status == 'Disetujui') $badge_class = 'bg-success';
                                                if ($status == 'Ditolak') $badge_class = 'bg-danger';
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($status); ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Status Peminjaman Alat Anda</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Alat</th>
                                    <th>Jumlah</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($alat_bookings)): ?>
                                    <tr><td colspan="5" class="text-center text-muted">Anda belum pernah meminjam alat.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($alat_bookings as $booking): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($booking['nama_alat']); ?></td>
                                            <td><?php echo htmlspecialchars($booking['jumlah_dipinjam']); ?></td>
                                            <td><?php echo (new DateTime($booking['tgl_pinjam']))->format('d M Y'); ?></td>
                                            <td><?php echo (new DateTime($booking['tgl_kembali']))->format('d M Y'); ?></td>
                                            <td>
                                                <?php
                                                $status = $booking['status_booking'];
                                                $badge_class = 'bg-secondary'; 
                                                if ($status == 'Pending') $badge_class = 'bg-warning text-dark';
                                                if ($status == 'Disetujui') $badge_class = 'bg-success';
                                                if ($status == 'Ditolak') $badge_class = 'bg-danger';
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($status); ?></span>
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
    </div>
</div>

<?php
require_once('templates/footer.php');
?>