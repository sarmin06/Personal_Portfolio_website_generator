<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION["user_id"] ?? 0;
$cv_id = isset($_GET["cv_id"]) ? (int) $_GET["cv_id"] : 0;

if (!$user_id || !$cv_id) {
    header("Location: dashboard.php");
    exit();
}

// Fetch CV role
$role_stmt = $conn->prepare("SELECT role FROM user_cvs WHERE id=? AND user_id=?");
$role_stmt->bind_param("ii", $cv_id, $user_id);
$role_stmt->execute();
$role_res = $role_stmt->get_result();
$role_data = $role_res->fetch_assoc();
$role = $role_data["role"] ?? "";

if (!$role) {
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

// Handle form submit
$error = "";
if (isset($_POST["submit"])) {
    $skills = $_POST["skills"] ?? "";
    $computer = $_POST["computer_proficiencies"] ?? "";
    $languages = $_POST["languages"] ?? "";
    $work = $_POST["work_experience"] ?? "";
    $interests = $_POST["interests"] ?? "";

    if (!empty($edu)) {
        $stmt = $conn->prepare("UPDATE education_skills SET
                    skills=?,
                    computer_proficiencies=?,
                    languages=?,
                    work_experience=?,
                    interests=?
                WHERE cv_id=?");
        $stmt->bind_param("sssssi", $skills, $computer, $languages, $work, $interests, $cv_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO education_skills
                    (cv_id, user_id, skills, computer_proficiencies, languages, work_experience, interests)
                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisssss", $cv_id, $user_id, $skills, $computer, $languages, $work, $interests);
    }

    if ($stmt->execute()) {
        // Redirect based on role
        if ($role === "Student") {
            header("Location: success.php?cv_id=" . $cv_id);
        } elseif ($role === "Teacher") {
            header("Location: publications.php?cv_id=" . $cv_id);
        } elseif ($role === "Engineer") {
            header("Location: coder.php?cv_id=" . $cv_id);
        }
        exit();
    } else {
        $error = "Database Error: " . $conn->error;
    }
}

function val($arr, $key)
{
    return htmlspecialchars($arr[$key] ?? "");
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
                    <i class="bi bi-gear-fill text-primary fs-2"></i>
                </div>
                <h2 class="fw-bold text-dark">Skills & Experience</h2>
                <p class="text-secondary">Detail your professional expertise and interests</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-4">
                    <label class="form-label">Professional Skills</label>
                    <textarea name="skills" class="form-control" rows="3"
                        placeholder="Professional Skills"><?php echo val($edu, "skills"); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Computer Proficiencies</label>
                    <textarea name="computer_proficiencies" class="form-control" rows="3"
                        placeholder="Computer Proficiencies"><?php echo val($edu, "computer_proficiencies"); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Languages Known</label>
                    <textarea name="languages" class="form-control" rows="2"
                        placeholder="Languages Known"><?php echo val($edu, "languages"); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Work Experience</label>
                    <textarea name="work_experience" class="form-control" rows="4"
                        placeholder="Work Experience"><?php echo val($edu, "work_experience"); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Personal Interests</label>
                    <textarea name="interests" class="form-control" rows="2"
                        placeholder="Personal Interests"><?php echo val($edu, "interests"); ?></textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-5">
                    <a href="education.php?cv_id=<?php echo $cv_id; ?>" class="btn btn-outline-secondary px-4"><i
                            class="bi bi-arrow-left me-2"></i> Back</a>
                    <button type="submit" name="submit" class="btn btn-primary px-5 shadow-sm">
                        <?php echo ($role === "Student") ? "Finish CV" : "Continue"; ?> <i
                            class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../views/layouts/footer.php"; ?>