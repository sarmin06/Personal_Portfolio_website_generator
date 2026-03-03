<?php
include "../core/auth.php";
include "../config/db.php";

$user_id = $_SESSION["user_id"];
$cv_id = isset($_GET["cv_id"]) ? (int) $_GET["cv_id"] : 0;

if (!$cv_id) {
    header("Location: dashboard.php");
    exit();
}

// Fetch existing data to pre-fill
$edu = [];
$stmt = $conn->prepare("SELECT * FROM education_skills WHERE cv_id=?");
$stmt->bind_param("i", $cv_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $edu = $result->fetch_assoc();
}

// Fetch CV role
$role_stmt = $conn->prepare("SELECT role FROM user_cvs WHERE id=? AND user_id=?");
$role_stmt->bind_param("ii", $cv_id, $user_id);
$role_stmt->execute();
$role_res = $role_stmt->get_result();
$role_data = $role_res->fetch_assoc();
$role = $role_data["role"] ?? "";

$error = "";

/* ==========================
   FORM SUBMIT
========================== */
if (isset($_POST["next"])) {
    $ssc = $_POST["ssc"];
    $ssc_session = $_POST["ssc_session"];
    $ssc_college = $_POST["ssc_college"];

    $hsc = $_POST["hsc"];
    $hsc_session = $_POST["hsc_session"];
    $hsc_college = $_POST["hsc_college"];

    $honours = $_POST["honours"];
    $honours_session = $_POST["honours_session"];
    $honours_college = $_POST["honours_college"];

    $masters = $_POST["masters"];
    $masters_session = $_POST["masters_session"];
    $masters_college = $_POST["masters_college"];

    if (empty($ssc) || empty($hsc) || empty($honours)) {
        $error = "SSC, HSC and Honours are required!";
    } else {
        if (!empty($edu)) {
            // UPDATE existing record
            $stmt = $conn->prepare("UPDATE education_skills SET
                ssc=?, ssc_session=?, ssc_college=?,
                hsc=?, hsc_session=?, hsc_college=?,
                honours=?, honours_session=?, honours_college=?,
                masters=?, masters_session=?, masters_college=?
                WHERE cv_id=?");

            $stmt->bind_param(
                "ssssssssssssi",
                $ssc,
                $ssc_session,
                $ssc_college,
                $hsc,
                $hsc_session,
                $hsc_college,
                $honours,
                $honours_session,
                $honours_college,
                $masters,
                $masters_session,
                $masters_college,
                $cv_id,
            );
        } else {
            // INSERT new record
            $stmt = $conn->prepare("INSERT INTO education_skills
                (cv_id, user_id, ssc,ssc_session,ssc_college,
                hsc,hsc_session,hsc_college,
                honours,honours_session,honours_college,
                masters,masters_session,masters_college)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

            $stmt->bind_param(
                "iissssssssssss",
                $cv_id,
                $user_id,
                $ssc,
                $ssc_session,
                $ssc_college,
                $hsc,
                $hsc_session,
                $hsc_college,
                $honours,
                $honours_session,
                $honours_college,
                $masters,
                $masters_session,
                $masters_college,
            );
        }

        if ($stmt->execute()) {
            header("Location: skills.php?cv_id=" . $cv_id);
            exit();
        } else {
            $error = "Database Error: " . $conn->error;
        }
    }
}

function val($arr, $key)
{
    return htmlspecialchars($arr[$key] ?? "");
}

include "../views/layouts/header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="box shadow-lg border-0">
            <!-- Step Indicator -->
            <div class="step-indicator mb-5">
                <div class="d-flex justify-content-between position-relative">
                    <div class="step-line"></div>
                    <div class="step-item completed" data-step="1">
                        <div class="step-number shadow-sm"><i class="bi bi-check"></i></div>
                        <div class="step-label">Personal</div>
                    </div>
                    <div class="step-item active" data-step="2">
                        <div class="step-number shadow-sm">2</div>
                        <div class="step-label">Education</div>
                    </div>
                    <div class="step-item" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Skills</div>
                    </div>
                    <?php if ($role !== "Student"): ?>
                        <div class="step-item" data-step="4">
                            <div class="step-number">4</div>
                            <div class="step-label">References</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="text-center mb-5">
                <div class="bg-primary bg-opacity-10 d-inline-block rounded-circle p-3 mb-3">
                    <i class="bi bi-mortarboard-fill text-primary fs-2"></i>
                </div>
                <h2 class="fw-bold text-dark">Educational Background</h2>
                <p class="text-secondary">Highlight your academic journey (SSC, HSC, & Honours are mandatory)</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <!-- SSC -->
                <div class="mb-5">
                    <h5 class="fw-bold mb-3 d-flex align-items-center"><span class="badge bg-primary me-2">1</span>
                        Secondary School Certificate (SSC)</h5>
                    <div class="row g-3">
                        <div class="col-md-6 text-start">
                            <label class="form-label">Passing Year / Session</label>
                            <input type="text" name="ssc_session" class="form-control"
                                value="<?php echo val($edu, "ssc_session"); ?>" required
                                placeholder="Passing Year / Session">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label">GPA / Result</label>
                            <input type="text" name="ssc" class="form-control" value="<?php echo val($edu, "ssc"); ?>"
                                required placeholder="GPA / Result">
                        </div>
                        <div class="col-12 text-start">
                            <label class="form-label">School Name</label>
                            <input type="text" name="ssc_college" class="form-control"
                                value="<?php echo val($edu, "ssc_college"); ?>" required
                                placeholder="Enter school name">
                        </div>
                    </div>
                </div>

                <!-- HSC -->
                <div class="mb-5">
                    <h5 class="fw-bold mb-3 d-flex align-items-center"><span class="badge bg-primary me-2">2</span>
                        Higher Secondary Certificate (HSC)</h5>
                    <div class="row g-3">
                        <div class="col-md-6 text-start">
                            <label class="form-label">Passing Year / Session</label>
                            <input type="text" name="hsc_session" class="form-control"
                                value="<?php echo val($edu, "hsc_session"); ?>" required
                                placeholder="Passing Year / Session">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label">GPA / Result</label>
                            <input type="text" name="hsc" class="form-control" value="<?php echo val($edu, "hsc"); ?>"
                                required placeholder="GPA / Result">
                        </div>
                        <div class="col-12 text-start">
                            <label class="form-label">College Name</label>
                            <input type="text" name="hsc_college" class="form-control"
                                value="<?php echo val($edu, "hsc_college"); ?>" required
                                placeholder="Enter college name">
                        </div>
                    </div>
                </div>

                <!-- Honours -->
                <div class="mb-5">
                    <h5 class="fw-bold mb-3 d-flex align-items-center"><span class="badge bg-primary me-2">3</span>
                        Graduation / Honours</h5>
                    <div class="row g-3">
                        <div class="col-md-6 text-start">
                            <label class="form-label">Passing Year / Session</label>
                            <input type="text" name="honours_session" class="form-control"
                                value="<?php echo val($edu, "honours_session"); ?>" required
                                placeholder="Passing Year / Session">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label">CGPA</label>
                            <input type="text" name="honours" class="form-control"
                                value="<?php echo val($edu, "honours"); ?>" required placeholder="CGPA">
                        </div>
                        <div class="col-12 text-start">
                            <label class="form-label">University Name</label>
                            <input type="text" name="honours_college" class="form-control"
                                value="<?php echo val($edu, "honours_college"); ?>" required
                                placeholder="Enter university name">
                        </div>
                    </div>
                </div>

                <!-- Masters -->
                <div class="mb-5">
                    <h5 class="fw-bold mb-3 d-flex align-items-center"><span class="badge bg-secondary me-2">4</span>
                        Post Graduation (Masters - Optional)</h5>
                    <div class="row g-3">
                        <div class="col-md-6 text-start">
                            <label class="form-label">Passing Year / Session</label>
                            <input type="text" name="masters_session" class="form-control"
                                value="<?php echo val($edu, "masters_session"); ?>"
                                placeholder="Passing Year / Session">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label">CGPA</label>
                            <input type="text" name="masters" class="form-control"
                                value="<?php echo val($edu, "masters"); ?>" placeholder="CGPA">
                        </div>
                        <div class="col-12 text-start">
                            <label class="form-label">University Name</label>
                            <input type="text" name="masters_college" class="form-control"
                                value="<?php echo val($edu, "masters_college"); ?>" placeholder="Enter university name">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-5">
                    <a href="personal.php?cv_id=<?php echo $cv_id; ?>" class="btn btn-outline-secondary px-4"><i
                            class="bi bi-arrow-left me-2"></i> Back</a>
                    <button type="submit" name="next" class="btn btn-primary px-5 shadow-sm">
                        Continue to Skills <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../views/layouts/footer.php"; ?>