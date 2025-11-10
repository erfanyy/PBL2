<?php
@include_once('config/database.php');

$total_visitors = "N/A";
$today_visitors = "N/A";

if (isset($pdo)) {
    try {
        $total_visitors = $pdo->query("SELECT COUNT(*) FROM tbl_visitors")->fetchColumn();
        $stmt_today = $pdo->prepare("SELECT COUNT(*) FROM tbl_visitors WHERE visit_date = :today");
        $stmt_today->execute([':today' => date('Y-m-d')]);
        $today_visitors = $stmt_today->fetchColumn();

    } catch (PDOException $e) {
    }
}
?>
</main>
<footer class="bg-dark text-white pt-5 pb-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold text-primary-orange">InLET Laboratory</h5>
                <p class="text-white-50">Information & Learning Engineering Technology. <br>Politeknik Negeri Malang.</p>
                <p class="text-white-50">
                    <i class="bi bi-geo-alt-fill me-2"></i> Jl. Soekarno Hatta No.9, Malang
                </p>
                <p class="text-white-50">
                    <i class="bi bi-envelope-fill me-2"></i> inlet@polinema.ac.id
                </p>
                <p class="text-white-50">
                    <i class="bi bi-telephone-fill me-2"></i> +62 341 07060097
                </p>
            </div>

            <div class="col-md-2 mb-4">
                <h5 class="fw-bold text-primary-orange">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="about.php" class="footer-link">About Us</a></li>
                    <li><a href="research_product.php" class="footer-link">Research Fields</a></li>
                    <li><a href="staff.php" class="footer-link">Our Team</a></li>
                    <li><a href="berita.php" class="footer-link">News</a></li>
                </ul>
            </div>

            <div class="col-md-3 mb-4">
                <h5 class="fw-bold text-primary-orange">Resources</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Publications</a></li>
                    <li><a href="research_product.php" class="footer-link">Research Projects</a></li>
                    <li><a href="research_product.php" class="footer-link">Lab Equipment</a></li>
                </ul>
            </div>

            <div class="col-md-3 mb-4">
                <h5 class="fw-bold text-primary-orange" >Statistics</h5>
                <div class="d-flex">
                    <div class="me-4">
                        <h3 class="fw-bold text-primary-orange mb-0"><?php echo $total_visitors; ?></h3>
                        <span class="text-white-50">All Views</span>
                    </div>
                    <div>
                        <h3 class="fw-bold text-primary-orange mb-0"><?php echo $today_visitors; ?></h3>
                        <span class="text-white-50">Today</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center pt-3 border-top border-secondary-subtle">
            &copy; <?php echo date('Y'); ?> InLET Laboratory - Politeknik Negeri Malang. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>