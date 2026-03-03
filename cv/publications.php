<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION["user_id"] ?? 0;
$cv_id = isset($_GET["cv_id"]) ? (int) $_GET["cv_id"] : 0;

if (!$user_id || !$cv_id) {
    header("Location: dashboard.php");
    exit();
}

$publications = "";
/* Fetch existing */
$stmt = $conn->prepare("SELECT publications FROM education_skills WHERE cv_id=?");
$stmt->bind_param("i", $cv_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    $data = $res->fetch_assoc();
    $publications = $data["publications"] ?? "";
}

/* Submit */
if (isset($_POST["submit"])) {
    $publications = mysqli_real_escape_string($conn, $_POST["publications"]);
    $stmt = $conn->prepare("UPDATE education_skills SET publications=? WHERE cv_id=?");
    $stmt->bind_param("si", $publications, $cv_id);

    if ($stmt->execute()) {
        header("Location: reference.php?cv_id=" . $cv_id);
        exit();
    }
}

include "../views/layouts/header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-9 col-lg-7">
        <div class="box shadow-lg border-0 text-start">
            <!-- Step Indicator -->
            <div class="step-indicator mb-5">
                <div class="d-flex justify-content-between position-relative">
                    <div class="step-line"></div>
                    <div class="step-item completed" data-step="1">
                        <div class="step-number shadow-sm"><i class="bi bi-check"></i></div>
                        <div class="step-label">Personal</div>
                    </div>
                    <div class="step-item completed" data-step="2">
                        <div class="step-number shadow-sm"><i class="bi bi-check"></i></div>
                        <div class="step-label">Education</div>
                    </div>
                    <div class="step-item active" data-step="3">
                        <div class="step-number shadow-sm">3</div>
                        <div class="step-label">Publications</div>
                    </div>
                    <div class="step-item" data-step="4">
                        <div class="step-number">4</div>
                        <div class="step-label">References</div>
                    </div>
                </div>
            </div>

            <div class="text-center mb-5">
                <div class="bg-primary bg-opacity-10 d-inline-block rounded-circle p-3 mb-3">
                    <i class="bi bi-journal-text text-primary fs-2"></i>
                </div>
                <h2 class="fw-bold text-dark">Research & Publications</h2>
                <p class="text-secondary">List your academic research, journals, or articles</p>
            </div>

            <form method="post">
                <div class="mb-4">
                    <label class="form-label">Publications / Achievements</label>
                    <textarea name="publications" class="form-control" rows="8"
                        placeholder="Format: Title, Journal/Conference, Year..."><?php echo htmlspecialchars($publications); ?></textarea>
                    <small class="text-muted mt-2 d-block">Tip: Use bullet points for better readability.</small>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-5">
                    <a href="skills.php?cv_id=<?php echo $cv_id; ?>" class="btn btn-outline-secondary px-4"><i
                            class="bi bi-arrow-left me-2"></i> Back</a>
                    <button type="submit" name="submit" class="btn btn-primary px-5 shadow-sm">
                        Continue to References <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../views/layouts/footer.php"; ?>