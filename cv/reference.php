<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION["user_id"] ?? 0;
$cv_id = isset($_GET["cv_id"]) ? (int) $_GET["cv_id"] : 0;

if (!$user_id || !$cv_id) {
    header("Location: dashboard.php");
    exit();
}

// Fetch existing data to pre-fill
$edu = [];
$stmt = $conn->prepare("SELECT * FROM education_skills WHERE cv_id=? LIMIT 1");
$stmt->bind_param("i", $cv_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $edu = $result->fetch_assoc();
}

// Fetch CV role for flow control
$role_stmt = $conn->prepare("SELECT role FROM user_cvs WHERE id=? AND user_id=?");
$role_stmt->bind_param("ii", $cv_id, $user_id);
$role_stmt->execute();
$role_res = $role_stmt->get_result();
$role_data = $role_res->fetch_assoc();
$role = $role_data["role"] ?? "";

// Students skip this page
if ($role === "Student") {
    header("Location: success.php?cv_id=" . $cv_id);
    exit();
}

$error = "";

if (isset($_POST["submit"])) {
    $reference1 = $_POST["reference1"] ?? "";
    $reference2 = $_POST["reference2"] ?? "";
    $reference3 = $_POST["reference3"] ?? "";

    if (empty($reference1) && empty($reference2) && empty($reference3)) {
        $error = "Please provide at least one reference!";
    } else {
        $stmt = $conn->prepare("UPDATE education_skills SET
                            reference1=?,
                            reference2=?,
                            reference3=?
                            WHERE cv_id=?");
        $stmt->bind_param("sssi", $reference1, $reference2, $reference3, $cv_id);

        if ($stmt->execute()) {
            header("Location: success.php?cv_id=" . $cv_id);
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
    <div class="col-md-9 col-lg-6">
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
                    <div class="step-item completed" data-step="3">
                        <div class="step-number shadow-sm"><i class="bi bi-check"></i></div>
                        <div class="step-label">Skills</div>
                    </div>
                    <div class="step-item active" data-step="4">
                        <div class="step-number shadow-sm">4</div>
                        <div class="step-label">References</div>
                    </div>
                </div>
            </div>

            <div class="text-center mb-5">
                <div class="bg-primary bg-opacity-10 d-inline-block rounded-circle p-3 mb-3">
                    <i class="bi bi-people-fill text-primary fs-2"></i>
                </div>
                <h2 class="fw-bold text-dark">Professional References</h2>
                <p class="text-secondary">Provide contact details for individuals who can vouch for your work</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-4">
                    <label class="form-label">Reference 1</label>
                    <textarea name="reference1" class="form-control" rows="3"
                        placeholder="Reference Details (Name, Position, Contact)"><?php echo val($edu, "reference1"); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Reference 2</label>
                    <textarea name="reference2" class="form-control" rows="3"
                        placeholder="Name, Position, Organization, Email/Phone"><?php echo val($edu, "reference2"); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Reference 3 (Optional)</label>
                    <textarea name="reference3" class="form-control" rows="3"
                        placeholder="Name, Position, Organization, Email/Phone"><?php echo val($edu, "reference3"); ?></textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-5">
                    <?php
                    $back_link = "skills.php";
                    if ($role === "Teacher")
                        $back_link = "publications.php";
                    elseif ($role === "Engineer")
                        $back_link = "coder.php";
                    ?>
                    <a href="<?php echo $back_link; ?>?cv_id=<?php echo $cv_id; ?>"
                        class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-2"></i> Back
                    </a>
                    <button type="submit" name="submit" class="btn btn-primary px-5 shadow-sm">
                        Finish CV <i class="bi bi-check-lg ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../views/layouts/footer.php"; ?>