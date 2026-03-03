<?php
include "../core/auth.php";
include "../config/db.php";
include "../views/layouts/header.php";

$user_id = $_SESSION["user_id"];

// Fetch user's CVs
$stmt = $conn->prepare(
    "SELECT * FROM user_cvs WHERE user_id=? ORDER BY created_at DESC",
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cv_result = $stmt->get_result();
$cvs = $cv_result->fetch_all(MYSQLI_ASSOC);
?>

<div class="pt-5">
    <div class="row align-items-end mb-5">
        <div class="col">
            <h1 class="display-5 fw-bold text-dark mb-2 text-gradient">Welcome Back,
                <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
            </h1>
            <p class="text-secondary mb-0">Manage your resumes and professional portfolios from one place.</p>
        </div>
        <div class="col-auto">
            <a href="role.php" class="btn btn-primary shadow-sm btn-lg">
                <i class="bi bi-plus-lg me-2"></i> Create New CV
            </a>
        </div>
    </div>

    <?php if (isset($_GET["success"])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlspecialchars($_GET["success"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php if (count($cvs) > 0): ?>
            <?php foreach ($cvs as $cv): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="glass-card cv-card h-100 overflow-hidden border-0">
                        <div class="card-body p-4 position-relative">
                            <div class="position-absolute top-0 end-0 p-3 opacity-10">
                                <i class="bi bi-file-earmark-text" style="font-size: 4rem;"></i>
                            </div>

                            <div class="mb-4">
                                <h4 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($cv["cv_title"]); ?></h4>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1">
                                        <i class="bi bi-person-badge me-1"></i> <?php echo htmlspecialchars($cv["role"]); ?>
                                    </span>
                                    <span class="text-secondary small fw-medium">
                                        <i class="bi bi-clock me-1"></i>
                                        <?php echo date("M j", strtotime($cv["created_at"])); ?>
                                    </span>
                                </div>
                            </div>

                            <p class="text-secondary small mb-4 line-clamp-2">
                                Your professional <?php echo strtolower($cv["role"]); ?> resume is ready for download or further
                                refinement.
                            </p>

                            <div class="d-flex gap-2 pt-3 border-top border-light">
                                <a href="cv.php?cv_id=<?php echo $cv["id"]; ?>"
                                    class="btn btn-primary btn-sm rounded-pill flex-grow-1 py-2">
                                    <i class="bi bi-eye"></i> View CV
                                </a>
                                <a href="personal.php?cv_id=<?php echo $cv["id"]; ?>"
                                    class="btn btn-outline-primary btn-sm rounded-pill flex-grow-1 py-2">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <button class="btn btn-link text-danger btn-sm p-0 ms-2" title="Delete"
                                    onclick="deleteCV(<?php echo $cv["id"]; ?>)">
                                    <i class="bi bi-trash3 fs-5"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="glass-card py-5 text-center px-4">
                    <div class="py-4">
                        <div class="bg-primary bg-opacity-10 d-inline-block rounded-circle p-4 mb-4">
                            <i class="bi bi-file-earmark-plus text-primary display-3"></i>
                        </div>
                        <h3 class="fw-bold mb-3">Your Journey Starts Here</h3>
                        <p class="text-secondary mb-4 mx-auto" style="max-width: 450px;">
                            You haven't created any CVs yet. Build a professional, high-impact resume in just a few steps.
                        </p>
                        <a href="role.php" class="btn btn-primary btn-lg px-5 shadow">
                            Create My First CV <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteCVForm" method="POST" action="delete_cv.php" style="display: none;">
    <input type="hidden" name="cv_id" id="deleteCVId">
</form>

<script>
    function deleteCV(cvId) {
        if (confirm("Are you sure you want to delete this CV? All data will be permanently removed.")) {
            document.getElementById('deleteCVId').value = cvId;
            document.getElementById('deleteCVForm').submit();
        }
    }
</script>

<?php include "../views/layouts/footer.php"; ?>