<?php

$page_title = 'Manajemen Booking Ruangan';
require_once('../templates/admin_header.php');
require_once('../config/database.php');

$error_message = '';
$success_message = '';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_booking = $_GET['id'];
    $action = $_GET['action'];
    $new_status = '';

    switch ($action) {
        case 'approve':
            $new_status = 'Disetujui';
            break;
        case 'reject':
            $new_status = 'Ditolak';
            break;
        case 'complete':
            $new_status = 'Selesai';
            break;
        default:
            $error_message = "Aksi tidak dikenal.";
    }

    if (!empty($new_status)) {
        try {

            $sql = "UPDATE tbl_booking_ruangan SET status_booking = :status WHERE id_booking_ruang = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':status' => $new_status, ':id' => $id_booking]);
            
            $success_message = "Status booking berhasil diubah menjadi '$new_status'.";

        } catch (PDOException $e) {
            $error_message = "Gagal mengubah status: " . $e->getMessage();
        }
    }
}

$pending_bookings = [];
$approved_bookings = [];
$history_bookings = [];

try {
    $sql = "SELECT 
                b.id_booking_ruang, 
                b.tgl_mulai_pinjam, 
                b.tgl_selesai_pinjam, 
                b.keperluan, 
                b.status_booking,
                r.nama_ruang,
                m.nama_lengkap AS nama_peminjam
            FROM 
                tbl_booking_ruangan b
            JOIN 
                tbl_ruangan r ON b.id_ruang = r.id_ruang
            LEFT JOIN 
                tbl_members m ON b.id_member = m.id_member
            ORDER BY 
                b.tgl_pinjam DESC";
            
    $stmt = $pdo->query($sql);
    $all_bookings = $stmt->fetchAll();
    foreach ($all_bookings as $booking) {
        switch ($booking['status_booking']) {
            case 'Pending':
                $pending_bookings[] = $booking;
                break;
            case 'Disetujui':
                $approved_bookings[] = $booking;
                break;
            case 'Ditolak':
            case 'Selesai':
                $history_bookings[] = $booking;
                break;
        }
    }

} catch (PDOException $e) {
    $error_message = "Gagal mengambil data booking: " . $e->getMessage();
}
?>

<div class="page-heading">
    <h3>Manajemen Booking Ruangan</h3>
    <p class="lead">Setujui atau tolak ajuan peminjaman ruangan yang masuk.</p>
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
                            <th>Ruangan</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Keperluan</th>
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
                                    <td><?php echo htmlspecialchars($booking['nama_ruang']); ?></td>
                                    <td><?php echo (new DateTime($booking['tgl_mulai_pinjam']))->format('d M Y, H:i'); ?></td>
                                    <td><?php echo (new DateTime($booking['tgl_selesai_pinjam']))->format('d M Y, H:i'); ?></td>
                                    <td><?php echo htmlspecialchars($booking['keperluan']); ?></td>
                                    <td>
                                        <a href="?action=approve&id=<?php echo $booking['id_booking_ruang']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Setujui booking ini?');">
                                            <i class="bi bi-check-lg"></i> Setujui
                                        </a>
                                        <a href="?action=reject&id=<?php echo $booking['id_booking_ruang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tolak booking ini?');">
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
                            <th>Ruangan</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($approved_bookings)): ?>
                            <tr><td colspan="5" class="text-center text-muted">Tidak ada ruangan yang sedang dipinjam.</td></tr>
                        <?php else: ?>
                            <?php foreach ($approved_bookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['nama_peminjam'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($booking['nama_ruang']); ?></td>
                                    <td><?php echo (new DateTime($booking['tgl_mulai_pinjam']))->format('d M Y, H:i'); ?></td>
                                    <td><?php echo (new DateTime($booking['tgl_selesai_pinjam']))->format('d M Y, H:i'); ?></td>
                                    <td>
                                        <a href="?action=complete&id=<?php echo $booking['id_booking_ruang']; ?>" class="btn btn-info btn-sm" onclick="return confirm('Tandai booking ini sebagai selesai?');">
                                            Tandai Selesai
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
                            <th>Ruangan</th>
                            <th>Waktu</th>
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
                                    <td><?php echo htmlspecialchars($booking['nama_ruang']); ?></td>
                                    <td><?php echo (new DateTime($booking['tgl_mulai_pinjam']))->format('d M Y'); ?></td>
                                    <td>
                                        <?php if ($booking['status_booking'] == 'Selesai'): ?>
                                            <span class="badge bg-secondary">Selesai</span>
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