<?php

$page_title = 'Manajemen Booking Alat';
require_once('../templates/admin_header.php');
require_once('../config/database.php');

$error_message = '';
$success_message = '';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_booking = $_GET['id'];
    $action = $_GET['action'];
    $pdo->beginTransaction(); 
    
    try {
        $stmt = $pdo->prepare("SELECT id_alat, jumlah_dipinjam, status_booking FROM tbl_booking_alat WHERE id_booking_alat = :id");
        $stmt->execute([':id' => $id_booking]);
        $booking = $stmt->fetch();

        if ($booking) {
            $id_alat = $booking['id_alat'];
            $jumlah = $booking['jumlah_dipinjam'];
            $status_lama = $booking['status_booking'];

            if ($action == 'approve' && $status_lama == 'Pending') {
                $stmt_approve = $pdo->prepare("UPDATE tbl_booking_alat SET status_booking = 'Disetujui' WHERE id_booking_alat = :id");
                $stmt_approve->execute([':id' => $id_booking]);
                $stmt_stock = $pdo->prepare("UPDATE tbl_alat SET jumlah_tersedia = jumlah_tersedia - :jumlah WHERE id_alat = :id_alat");
                $stmt_stock->execute([':jumlah' => $jumlah, ':id_alat' => $id_alat]);
                
                $success_message = "Booking disetujui. Stok alat telah dikurangi.";

            } elseif ($action == 'reject' && $status_lama == 'Pending') {
                $stmt_reject = $pdo->prepare("UPDATE tbl_booking_alat SET status_booking = 'Ditolak' WHERE id_booking_alat = :id");
                $stmt_reject->execute([':id' => $id_booking]);
                
                $success_message = "Booking ditolak.";

            } elseif ($action == 'return' && $status_lama == 'Disetujui') {
                $stmt_return = $pdo->prepare("UPDATE tbl_booking_alat SET status_booking = 'Dikembalikan' WHERE id_booking_alat = :id");
                $stmt_return->execute([':id' => $id_booking]);
                $stmt_stock = $pdo->prepare("UPDATE tbl_alat SET jumlah_tersedia = jumlah_tersedia + :jumlah WHERE id_alat = :id_alat");
                $stmt_stock->execute([':jumlah' => $jumlah, ':id_alat' => $id_alat]);
                
                $success_message = "Alat ditandai telah kembali. Stok telah dikembalikan.";
            } else {
                $error_message = "Aksi tidak valid untuk status booking saat ini.";
            }
        }
        $pdo->commit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        $error_message = "Gagal mengubah status: " . $e->getMessage();
    }
}

$pending_bookings = [];
$approved_bookings = [];
$history_bookings = [];

try {
    $sql = "SELECT 
                b.id_booking_alat, 
                b.tgl_pinjam, 
                b.tgl_kembali, 
                b.jumlah_dipinjam,
                b.keperluan, 
                b.status_booking,
                a.nama_alat,
                m.nama_lengkap AS nama_peminjam
            FROM 
                tbl_booking_alat b
            JOIN 
                tbl_alat a ON b.id_alat = a.id_alat
            LEFT JOIN 
                tbl_members m ON b.id_member = m.id_member
            ORDER BY 
                b.tgl_pinjam DESC";
            
    $stmt = $pdo->query($sql);
    $all_bookings = $stmt->fetchAll();

    // Pisahkan booking berdasarkan statusnya
    foreach ($all_bookings as $booking) {
        switch ($booking['status_booking']) {
            case 'Pending':
                $pending_bookings[] = $booking;
                break;
            case 'Disetujui':
                $approved_bookings[] = $booking;
                break;
            case 'Ditolak':
            case 'Dikembalikan':
                $history_bookings[] = $booking;
                break;
        }
    }

} catch (PDOException $e) {
    $error_message = "Gagal mengambil data booking: " . $e->getMessage();
}
?>

<div class="page-heading">
    <h3>Manajemen Booking Alat</h3>
    <p class="lead">Setujui atau tolak ajuan peminjaman alat yang masuk.</p>
</div>
<div class="page-content">
    
    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Ajuan Tertunda (Pending)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pending_bookings)): ?>
                            <tr><td colspan="6" class="text-center text-muted">Tidak ada ajuan tertunda.</td></tr>
                        <?php else: ?>
                            <?php foreach ($pending_bookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['nama_peminjam'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($booking['nama_alat']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['jumlah_dipinjam']); ?></td>
                                    <td><?php echo (new DateTime($booking['tgl_pinjam']))->format('d M Y'); ?></td>
                                    <td><?php echo (new DateTime($booking['tgl_kembali']))->format('d M Y'); ?></td>
                                    <td>
                                        <a href="?action=approve&id=<?php echo $booking['id_booking_alat']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Setujui booking ini? Stok akan dikurangi.');">
                                            <i class="bi bi-check-lg"></i> Setujui
                                        </a>
                                        <a href="?action=reject&id=<?php echo $booking['id_booking_alat']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tolak booking ini?');">
                                            <i class="bi bi-x-lg"></i> Tolak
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

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Sedang Dipinjam (Disetujui)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Jumlah</th>
                            <th>Tgl Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($approved_bookings)): ?>
                            <tr><td colspan="5" class="text-center text-muted">Tidak ada alat yang sedang dipinjam.</td></tr>
                        <?php else: ?>
                            <?php foreach ($approved_bookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['nama_peminjam'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($booking['nama_alat']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['jumlah_dipinjam']); ?></td>
                                    <td><?php echo (new DateTime($booking['tgl_kembali']))->format('d M Y'); ?></td>
                                    <td>
                                        <a href="?action=return&id=<?php echo $booking['id_booking_alat']; ?>" class="btn btn-info btn-sm" onclick="return confirm('Tandai alat ini sudah kembali? Stok akan dikembalikan.');">
                                            Tandai Kembali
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

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Riwayat Booking (Selesai / Ditolak)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($history_bookings)): ?>
                            <tr><td colspan="4" class="text-center text-muted">Tidak ada riwayat booking.</td></tr>
                        <?php else: ?>
                            <?php foreach ($history_bookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['nama_peminjam'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($booking['nama_alat']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['jumlah_dipinjam']); ?></td>
                                    <td>
                                        <?php if ($booking['status_booking'] == 'Dikembalikan'): ?>
                                            <span class="badge bg-secondary">Dikembalikan</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><?php echo htmlspecialchars($booking['status_booking']); ?></span>
                                        <?php endif; ?>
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