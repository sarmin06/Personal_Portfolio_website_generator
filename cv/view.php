<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

function showCode($file)
{
    if (file_exists($file)) {
        return htmlspecialchars(file_get_contents($file));
    }
    return "File not found.";
}

include "../config/db.php";
include "../views/layouts/header.php";

$user_id = $_SESSION["user_id"];
$cv_id = isset($_GET['cv_id']) ? (int) $_GET['cv_id'] : 0;

// Fetch CV role
$role = "";
$stmt = $conn->prepare("SELECT role FROM user_cvs WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $cv_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $role = $row["role"];
}

if (!$role) {
    header("Location: dashboard.php");
    exit();
}

// Define files per role
$base_files = ["../config/db.php", "personal.php", "education.php", "skills.php"];
$role_files = [];

if ($role === "Student") {
    $role_files = $base_files;
} elseif ($role === "Teacher") {
    $role_files = array_merge($base_files, ["publications.php", "reference.php"]);
} elseif ($role === "Engineer") {
    $role_files = array_merge($base_files, ["coder.php"]);
}
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-5 fw-bold text-dark mb-1">Source Code</h1>
            <p class="text-secondary">Review the underlying architecture for the <strong><?php echo $role; ?></strong>
                flow.</p>
        </div>
        <a href="success.php?cv_id=<?php echo $cv_id; ?>" class="btn btn-outline-primary px-4">
            <i class="bi bi-arrow-left me-2"></i> Back to Success
        </a>
    </div>

    <div class="row g-4 text-start">
        <?php foreach ($role_files as $file):
            $display_name = (strpos($file, "../") !== false) ? str_replace("../", "", $file) : "cv/" . $file;
            ?>
            <div class="col-12">
                <div class="glass-card overflow-hidden">
                    <div class="bg-dark p-3 d-flex align-items-center justify-content-between">
                        <span class="text-white-50 small fw-mono"><?php echo $display_name; ?></span>
                        <div class="d-flex gap-2">
                            <span class="bg-danger rounded-circle" style="width:10px; height:10px;"></span>
                            <span class="bg-warning rounded-circle" style="width:10px; height:10px;"></span>
                            <span class="bg-success rounded-circle" style="width:10px; height:10px;"></span>
                        </div>
                    </div>
                    <div class="p-0">
                        <pre class="m-0 p-4 bg-dark text-light border-0"
                            style="max-height: 400px; font-size: 0.85rem;"><code><?php echo showCode($file); ?></code></pre>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    pre {
        overflow-x: auto;
    }

    code {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
    }
</style>

<?php include "../views/layouts/footer.php"; ?>