<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}
$cv_id = isset($_GET["cv_id"]) ? (int) $_GET["cv_id"] : 0;
include "../views/layouts/header.php";
?>

<div class="center-page">
    <div class="glass-card p-5 text-center" style="width: 100%; max-width: 550px;">
        <div class="mb-4">
            <div class="bg-primary bg-opacity-10 d-inline-block rounded-circle p-4 mb-3">
                <i class="bi bi-patch-check-fill text-primary display-4"></i>
            </div>
            <h1 class="fw-bold mb-2">Build Successful!</h1>
            <p class="text-secondary">Your professional CV has been generated and is ready to use.</p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12">
                <a href="cv.php?cv_id=<?php echo $cv_id; ?>" class="btn btn-primary btn-lg w-100 shadow-sm">
                    <i class="bi bi-eye-fill me-2"></i> View Final CV
                </a>
            </div>
            <div class="col-sm-6">
                <a href="download.php?cv_id=<?php echo $cv_id; ?>" class="btn btn-outline-primary w-100">
                    <i class="bi bi-file-earmark-pdf-fill me-2"></i> Download PDF
                </a>
            </div>
            <div class="col-sm-6">
                <a href="view.php?cv_id=<?php echo $cv_id; ?>"
                    class="btn btn-outline-primary w-100 py-3 rounded-pill h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-code-square fs-4 mb-2"></i>
                    <span>Review Logic</span>
                </a>
            </div>
        </div>

        <hr class="my-4 opacity-50">

        <a href="dashboard.php"
            class="text-primary text-decoration-none fw-bold d-flex align-items-center justify-content-center">
            <i class="bi bi-grid-fill me-2"></i> Back to My Dashboard
        </a>
    </div>
</div>

<?php include "../views/layouts/footer.php"; ?>