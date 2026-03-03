<?php
include "../config/db.php";
include "../core/admin_auth.php";
include "../views/layouts/header.php";

if (!isset($_GET["user_id"])) {
    header("Location: index.php");
    exit();
}

$target_user_id = (int) $_GET["user_id"];

// Fetch user info
$user_stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$user_stmt->bind_param("i", $target_user_id);
$user_stmt->execute();
$user_res = $user_stmt->get_result();
$target_user = $user_res->fetch_assoc();

if (!$target_user) {
    die("User not found.");
}

// Fetch user's CVs
$cv_stmt = $conn->prepare(
    "SELECT * FROM user_cvs WHERE user_id=? ORDER BY created_at DESC",
);
$cv_stmt->bind_param("i", $target_user_id);
$cv_stmt->execute();
$cv_result = $cv_stmt->get_result();
$cvs = $cv_result->fetch_all(MYSQLI_ASSOC);
?>

<div class="pt-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">User CVs</li>
        </ol>
    </nav>

    <div class="row align-items-end mb-5">
        <div class="col">
            <h1 class="display-5 fw-bold text-dark mb-2">CV Archive</h1>
            <p class="text-secondary mb-0">Managing documents for
                <strong><?php echo htmlspecialchars($target_user["name"] ?: $target_user["email"]); ?></strong>
            </p>
        </div>
        <div class="col-auto">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <div class="row g-4">
        <?php if (count($cvs) > 0): ?>
            <?php foreach ($cvs as $cv): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="glass-card cv-card h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h4 class="mb-1 text-dark"><?php echo htmlspecialchars($cv["cv_title"]); ?></h4>
                                    <?php if (!empty($cv["remarks"])): ?>
                                        <div class="small text-muted italic mb-2">
                                            <i class="bi bi-info-circle me-1"></i>
                                            <?php echo htmlspecialchars($cv["remarks"]); ?>
                                        </div>
                                    <?php endif; ?>
                                    <span class="cv-tag bg-primary bg-opacity-10 text-primary">
                                        <?php echo htmlspecialchars($cv["role"]); ?>
                                    </span>
                                </div>
                                <div class="text-muted small fw-medium">
                                    <?php echo date("M j, Y", strtotime($cv["created_at"])); ?>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <a href="view_cv.php?cv_id=<?php echo $cv["id"]; ?>"
                                    class="btn btn-primary btn-sm shadow-sm py-2">
                                    <i class="bi bi-info-circle me-1"></i> Admin View
                                </a>
                                <a href="../cv/cv.php?cv_id=<?php echo $cv["id"]; ?>"
                                    class="btn btn-outline-primary btn-sm py-2">
                                    <i class="bi bi-eye me-1"></i> Public Layout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="bg-light bg-opacity-50 rounded-4 p-5">
                    <i class="bi bi-file-earmark-x text-secondary display-1 mb-3"></i>
                    <h4 class="text-secondary fw-bold">No CVs Created</h4>
                    <p class="text-muted">This user has not generated any resumes yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "../views/layouts/footer.php"; ?>