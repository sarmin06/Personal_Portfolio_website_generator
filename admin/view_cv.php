<?php
include "../core/admin_auth.php";
include "../config/db.php";
include "../views/layouts/header.php";

if (!isset($_GET["cv_id"])) {
    header("Location: index.php?error=" . urlencode("CV ID missing."));
    exit();
}

$cv_id = (int) $_GET["cv_id"];

// Fetch CV details and ownership
$cv_stmt = $conn->prepare("SELECT user_id, role, cv_title FROM user_cvs WHERE id = ?");
$cv_stmt->bind_param("i", $cv_id);
$cv_stmt->execute();
$cv_res = $cv_stmt->get_result();
$cv_data = $cv_res->fetch_assoc();

if (!$cv_data) {
    header("Location: index.php?error=" . urlencode("CV not found."));
    exit();
}

$user_id = $cv_data['user_id'];
$cv_role = $cv_data['role'];
$cv_title = $cv_data['cv_title'];

/* ==========================
   Fetch User Info
========================== */
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

if (!$user) {
    header("Location: index.php?error=" . urlencode("User not found."));
    exit();
}

/* ==========================
   Fetch Personal Info
========================== */
$p_stmt = $conn->prepare("SELECT * FROM personal_info WHERE cv_id = ?");
$p_stmt->bind_param("i", $cv_id);
$p_stmt->execute();
$personal = $p_stmt->get_result()->fetch_assoc();

/* ==========================
   Fetch Education & Skills
========================= */
$e_stmt = $conn->prepare("SELECT * FROM education_skills WHERE cv_id = ?");
$e_stmt->bind_param("i", $cv_id);
$e_stmt->execute();
$edu = $e_stmt->get_result()->fetch_assoc();

function show($arr, $key)
{
    return htmlspecialchars($arr[$key] ?? "");
}
?>

<div class="mb-4 d-print-none d-flex justify-content-between align-items-center">
    <div>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">
            &larr; Global Dashboard
        </a>
        <a href="user_cvs.php?user_id=<?php echo $user_id; ?>" class="btn btn-outline-primary btn-sm ms-2">
            &larr; Back to User's CVs
        </a>
    </div>
    <span class="text-muted small">Viewing CV: <strong><?php echo htmlspecialchars($cv_title); ?></strong></span>
</div>

<div class="row">
    <div class="col-md-4">
        <!-- User Profile Card -->
        <div class="glass-card mb-4 overflow-hidden">
            <div class="card-body text-center p-4">
                <?php if ($personal && !empty($personal["image"])): ?>
                    <img src="../assets/uploads/<?php echo show(
                        $personal,
                        "image",
                    ); ?>" class="rounded-circle mb-3 border shadow-sm" width="120" height="120"
                        style="object-fit: cover;">
                <?php else: ?>
                    <div class="bg-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center border shadow-sm"
                        style="width: 120px; height: 120px;">
                        <i class="bi bi-person text-secondary fs-1"></i>
                    </div>
                <?php endif; ?>

                <h4 class="mb-1">
                    <?php echo show($user, "name") ?: "No Name Provided"; ?>
                </h4>
                <p class="text-muted mb-2">
                    <?php echo htmlspecialchars($cv_role); ?>
                </p>
                <span class="badge bg-primary">
                    <?php echo show($user, "email"); ?>
                </span>
            </div>
            <ul class="list-group list-group-flush border-top">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    User ID <span class="fw-bold">
                        <?php echo $user_id; ?>
                    </span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    Registered <span class="text-muted">
                        <?php echo date(
                            "M j, Y",
                            strtotime($user["created_at"]),
                        ); ?>
                    </span>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Details Sections -->
        <div class="glass-card mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="mb-0 text-primary fw-bold">Personal Details</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if ($personal): ?>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="text-muted small d-block">Phone</label>
                            <span>
                                <?php echo show($personal, "phone") ?: "N/A"; ?>
                            </span>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted small d-block">Religion</label>
                            <span>
                                <?php echo show($personal, "religion") ?: "N/A"; ?>
                            </span>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted small d-block">Nationality</label>
                            <span>
                                <?php echo show($personal, "nationality") ?: "N/A"; ?>
                            </span>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small d-block">Present Address</label>
                            <span>
                                <?php echo show($personal, "present_address") ?: "N/A"; ?>
                            </span>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small d-block">Permanent Address</label>
                            <span>
                                <?php echo show($personal, "permanent_address") ?: "N/A"; ?>
                            </span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle"></i> No personal information found for CV ID
                        <?php echo $cv_id; ?>.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="glass-card mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="mb-0 text-success fw-bold">Education & Career</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if ($edu): ?>
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">Academics</h6>
                        <?php if (!empty($edu["ssc"])): ?>
                            <p class="mb-1"><strong>SSC:</strong>
                                <?php echo show($edu, "ssc"); ?> (
                                <?php echo show($edu, "ssc_session"); ?>) -
                                <?php echo show($edu, "ssc_college"); ?>
                            </p>
                        <?php endif; ?>
                        <?php if (!empty($edu["hsc"])): ?>
                            <p class="mb-1"><strong>HSC:</strong>
                                <?php echo show($edu, "hsc"); ?> (
                                <?php echo show($edu, "hsc_session"); ?>) -
                                <?php echo show($edu, "hsc_college"); ?>
                            </p>
                        <?php endif; ?>
                        <?php if (!empty($edu["honours"])): ?>
                            <p class="mb-1"><strong>Honours:</strong>
                                <?php echo show($edu, "honours"); ?> (
                                <?php echo show($edu, "honours_session"); ?>) -
                                <?php echo show($edu, "honours_college"); ?>
                            </p>
                        <?php endif; ?>
                        <?php if (!empty($edu["masters"])): ?>
                            <p class="mb-1"><strong>Masters:</strong>
                                <?php echo show($edu, "masters"); ?> (
                                <?php echo show($edu, "masters_session"); ?>) -
                                <?php echo show($edu, "masters_college"); ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">Skills & Expertise</h6>
                        <label class="text-muted small d-block">Hard Skills</label>
                        <p>
                            <?php echo nl2br(show($edu, "skills") ?: "None listed"); ?>
                        </p>

                        <label class="text-muted small d-block">Computer Proficiency</label>
                        <p>
                            <?php echo nl2br(show($edu, "computer_proficiencies") ?: "None listed"); ?>
                        </p>
                    </div>

                    <div class="mb-4">
                        <h6 class="border-bottom pb-2">Experience & More</h6>
                        <label class="text-muted small d-block">Work Experience</label>
                        <p>
                            <?php echo nl2br(show($edu, "work_experience") ?: "None listed"); ?>
                        </p>

                        <label class="text-muted small d-block">Languages</label>
                        <p>
                            <?php echo show($edu, "languages") ?: "None listed"; ?>
                        </p>
                    </div>

                    <?php if (strcasecmp($cv_role, "Teacher") === 0): ?>
                        <div class="mb-4">
                            <h6 class="border-bottom pb-2 text-info">Teacher Specifics</h6>
                            <label class="text-muted small d-block">Publications</label>
                            <p>
                                <?php echo nl2br(show($edu, "publications") ?: "None listed"); ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if (strcasecmp($cv_role, "Engineer") === 0): ?>
                        <div class="mb-4">
                            <h6 class="border-bottom pb-2 text-info">Engineer Specifics</h6>
                            <label class="text-muted small d-block">Coding Profile</label>
                            <p>
                                <?php echo nl2br(show($edu, "coding_profile") ?: "None listed"); ?>
                            </p>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle"></i> No educational records found for CV ID
                        <?php echo $cv_id; ?>.
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-light text-center py-3 d-print-none">
                <a href="../cv/cv.php?cv_id=<?php echo $cv_id; ?>" target="_blank" class="btn btn-primary">
                    <i class="bi bi-eye"></i> View Public CV Layout
                </a>
            </div>
        </div>
    </div>
</div>

<?php include "../views/layouts/footer.php"; ?>