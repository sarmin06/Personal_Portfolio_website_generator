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
$personal = [];
$stmt = $conn->prepare("SELECT * FROM personal_info WHERE cv_id=?");
$stmt->bind_param("i", $cv_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $personal = $result->fetch_assoc();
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
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $nationality = $_POST["nationality"];
    $religion = $_POST["religion"];
    $present_address = $_POST["present_address"];
    $permanent_address = $_POST["permanent_address"];

    // Image Upload
    $image_name = $personal["image"] ?? "";
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $file_name = $_FILES["image"]["name"];
        $file_size = $_FILES["image"]["size"];
        $file_tmp = $_FILES["image"]["tmp_name"];
        $file_type = $_FILES["image"]["type"];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_exts = ["jpg", "jpeg", "png", "webp"];

        if (in_array($file_ext, $allowed_exts)) {
            if ($file_size <= 26214400) { // 25MB
                $image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $file_name);
                if (!move_uploaded_file($file_tmp, "../assets/uploads/" . $image_name)) {
                    $error = "Failed to upload image. Check folder permissions.";
                }
            } else {
                $error = "Image size exceeds 25MB limit.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, and WebP are allowed.";
        }
    }

    if (empty($error)) {
        if (!empty($personal)) {
            // UPDATE existing record
            $stmt = $conn->prepare(
                "UPDATE personal_info SET name=?, phone=?, email=?, nationality=?, religion=?, present_address=?, permanent_address=?, image=? WHERE cv_id=?",
            );
            $stmt->bind_param(
                "ssssssssi",
                $name,
                $phone,
                $email,
                $nationality,
                $religion,
                $present_address,
                $permanent_address,
                $image_name,
                $cv_id,
            );
        } else {
            // INSERT new record
            $stmt = $conn->prepare(
                "INSERT INTO personal_info (cv_id, name, phone, email, nationality, religion, present_address, permanent_address, image) VALUES (?,?,?,?,?,?,?,?,?)",
            );
            $stmt->bind_param(
                "issssssss",
                $cv_id,
                $name,
                $phone,
                $email,
                $nationality,
                $religion,
                $present_address,
                $permanent_address,
                $image_name,
            );
        }

        if ($stmt->execute()) {
            header("Location: education.php?cv_id=" . $cv_id);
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
    <div class="col-md-9 col-lg-7">
        <div class="box shadow-lg border-0">
            <div class="text-center mb-5">
                <!-- Step Indicator -->
                <div class="step-indicator mb-5">
                    <div class="d-flex justify-content-between position-relative">
                        <div class="step-line"></div>
                        <div class="step-item active" data-step="1">
                            <div class="step-number shadow-sm">1</div>
                            <div class="step-label">Personal</div>
                        </div>
                        <div class="step-item" data-step="2">
                            <div class="step-number">2</div>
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
                        <i class="bi bi-person-lines-fill text-primary fs-2"></i>
                    </div>
                    <h2 class="fw-bold text-dark">Personal Information</h2>
                    <p class="text-secondary">Start by providing your primary contact details.</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="row g-4 mb-4 text-start">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control"
                            value="<?php echo val($personal, "name"); ?>" required placeholder="Full Name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control"
                            value="<?php echo val($personal, "phone"); ?>" required placeholder="Phone Number">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Professional Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?php echo val($personal, "email"); ?>" required placeholder="Email Address">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nationality</label>
                        <input type="text" name="nationality" class="form-control"
                            value="<?php echo val($personal, "nationality"); ?>" placeholder="Nationality">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Religion (Optional)</label>
                        <input type="text" name="religion" class="form-control"
                            value="<?php echo val($personal, "religion"); ?>" placeholder="Religion">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Present Address</label>
                        <textarea name="present_address" class="form-control" rows="2"
                            placeholder="Present Address"><?php echo val($personal, "present_address"); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Permanent Address</label>
                        <textarea name="permanent_address" class="form-control" rows="2"
                            placeholder="Permanent Address"><?php echo val($personal, "permanent_address"); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Profile Image</label>
                        <div class="d-flex align-items-center gap-4">
                            <?php if (!empty($personal["image"])): ?>
                                <img src="../assets/uploads/<?php echo $personal["image"]; ?>"
                                    class="rounded-circle shadow-sm border" width="80" height="80"
                                    style="object-fit:cover;">
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <small class="text-muted mt-2 d-block">Recommended: Square image, max 25MB.</small>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-5">
                    <a href="dashboard.php" class="btn btn-outline-secondary px-4"><i class="bi bi-x-lg me-2"></i>
                        Cancel</a>
                    <button type="submit" name="next" class="btn btn-primary px-5 shadow-sm">
                        Continue to Education <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../views/layouts/footer.php"; ?>