<?php
$page_title = 'Dashboard';
require_once('../templates/admin_header.php');
require_once('../config/database.php');

try {
    $stmt_visitors = $pdo->query("SELECT COUNT(*) FROM tbl_visitors");
    $total_visitors = $stmt_visitors->fetchColumn();
    $stmt_staff = $pdo->query("SELECT COUNT(*) FROM tbl_staff");
    $total_staff = $stmt_staff->fetchColumn();
    $stmt_products = $pdo->query("SELECT COUNT(*) FROM tbl_products");
    $total_products = $stmt_products->fetchColumn();
    $stmt_berita = $pdo->query("SELECT COUNT(*) FROM tbl_berita");
    $total_berita = $stmt_berita->fetchColumn();
    $monthly_counts = array_fill(0, 12, 0);
    $sql = "SELECT EXTRACT(MONTH FROM visit_date) AS month, COUNT(*) AS visit_count
            FROM tbl_visitors
            WHERE EXTRACT(YEAR FROM visit_date) = EXTRACT(YEAR FROM CURRENT_DATE)
            GROUP BY month";
    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll();
    foreach ($results as $row) {
        $month_index = (int)$row['month'] - 1; 
        $count = (int)$row['visit_count'];
        $monthly_counts[$month_index] = $count;
    }
} catch (PDOException $e) {
    $total_visitors = $total_staff = $total_products = $total_berita = "N/A";
    $monthly_counts = array_fill(0, 12, 0); 
    $db_error = $e->getMessage();
}
?>

<div class="page-heading">
    <h3>Dashboard Admin</h3>
    <p class="lead">Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-12">
            
            <?php if (isset($db_error)): ?>
                <div class="alert alert-danger">
                    Gagal mengambil data: <?php echo $db_error; ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5 d-flex align-items-center">
                            <div class="stats-icon purple me-3">
                                <i class="bi bi-eye-fill fs-4"></i>
                            </div>
                            <div class="ms-1">
                                <h6 class="text-muted font-semibold">Total Kunjungan</h6>
                                <h6 class="font-extrabold mb-0"><?php echo $total_visitors; ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5 d-flex align-items-center">
                            <div class="stats-icon blue me-3">
                                <i class="bi bi-people-fill fs-4"></i>
                            </div>
                            <div class="ms-1">
                                <h6 class="text-muted font-semibold">Total Anggota</h6>
                                <h6 class="font-extrabold mb-0"><?php echo $total_staff; ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5 d-flex align-items-center">
                            <div class="stats-icon green me-3">
                                <i class="bi bi-box-seam-fill fs-4"></i>
                            </div>
                            <div class="ms-1">
                                <h6 class="text-muted font-semibold">Total Produk</h6>
                                <h6 class="font-extrabold mb-0"><?php echo $total_products; ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5 d-flex align-items-center">
                            <div class="stats-icon red me-3">
                                <i class="bi bi-newspaper fs-4"></i>
                            </div>
                            <div class="ms-1">
                                <h6 class="text-muted font-semibold">Total Berita</h6>
                                <h6 class="font-extrabold mb-0"><?php echo $total_berita; ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Kunjungan Website (Tahun Ini)</h4>
                        </div>
                        <div class="card-body">
                            <div id="chart-profile-visit"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
<?php
require_once('../templates/admin_footer.php');
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var optionsProfileVisit = {
        annotations: {
            position: 'back'
        },
        dataLabels: {
            enabled: false
        },
        chart: {
            type: 'bar',
            height: 300,
            toolbar: {
                show: false 
            }
        },
        fill: {
            opacity: 1
        },
        plotOptions: {},
        series: [{
            name: 'Kunjungan',
            data: <?php echo json_encode(array_values($monthly_counts)); ?>
        }],
        colors: '#435ebe', 
        xaxis: {
            categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        },
    };

    var chartProfileVisit = new ApexCharts(document.querySelector("#chart-profile-visit"), optionsProfileVisit);
    chartProfileVisit.render();
});
</script>