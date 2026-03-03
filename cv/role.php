<?php
include "../core/auth.php";
include "../config/db.php";

$user_id = $_SESSION["user_id"];

if (isset($_POST["next"])) {
    $role = mysqli_real_escape_string($conn, $_POST["role"]);
    $title = "My CV - " . date("Y-m-d H:i");
    $stmt = $conn->prepare("INSERT INTO user_cvs (user_id, role, cv_title) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $role, $title);
    $stmt->execute();
    $cv_id = $conn->insert_id;

    header("Location: personal.php?cv_id=" . $cv_id);
    exit();
}

include "../views/layouts/header.php";
?>

<div class="center-page">
    <div class="glass-card p-5" style="width: 100%; max-width: 650px;">
        <div class="text-center mb-5">
            <div class="bg-primary bg-opacity-10 d-inline-block rounded-circle p-3 mb-3">
                <i class="bi bi-person-badge text-primary fs-2"></i>
            </div>
            <h2 class="fw-bold text-dark">Who are you building for?</h2>
            <p class="text-secondary">Tailor your resume experience with role-specific sections.</p>
        </div>

        <form method="post">
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <input type="radio" class="btn-check" name="role" id="role-student" value="Student" required
                        autocomplete="off">
                    <label
                        class="btn btn-outline-primary w-100 p-4 text-start d-flex align-items-center role-label-card"
                        for="role-student">
                        <div class="role-icon-box bg-primary bg-opacity-10 rounded-pill me-3 shadow-sm">
                            <i class="bi bi-mortarboard fs-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold fs-5">Student / Fresher</div>
                            <div class="small opacity-75">Education-focused layout with skill highlights.</div>
                        </div>
                        <div class="check-mark opacity-0">
                            <i class="bi bi-check-circle-fill fs-4"></i>
                        </div>
                    </label>
                </div>

                <div class="col-12">
                    <input type="radio" class="btn-check" name="role" id="role-teacher" value="Teacher"
                        autocomplete="off">
                    <label
                        class="btn btn-outline-primary w-100 p-4 text-start d-flex align-items-center role-label-card"
                        for="role-teacher">
                        <div class="role-icon-box bg-primary bg-opacity-10 rounded-pill me-3 shadow-sm">
                            <i class="bi bi-journal-text fs-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold fs-5">Educator / Teacher</div>
                            <div class="small opacity-75">Showcase publications and academic research.</div>
                        </div>
                        <div class="check-mark opacity-0">
                            <i class="bi bi-check-circle-fill fs-4"></i>
                        </div>
                    </label>
                </div>

                <div class="col-12">
                    <input type="radio" class="btn-check" name="role" id="role-engineer" value="Engineer"
                        autocomplete="off">
                    <label
                        class="btn btn-outline-primary w-100 p-4 text-start d-flex align-items-center role-label-card"
                        for="role-engineer">
                        <div class="role-icon-box bg-primary bg-opacity-10 rounded-pill me-3 shadow-sm">
                            <i class="bi bi-cpu fs-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold fs-5">Software Engineer</div>
                            <div class="small opacity-75">Deep-dive into tech stacks and coding profiles.</div>
                        </div>
                        <div class="check-mark opacity-0">
                            <i class="bi bi-check-circle-fill fs-4"></i>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" name="next" class="btn btn-primary w-100 btn-lg shadow-sm py-3 mt-3">
                Continue to Personal Info <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>
    </div>
</div>

<style>
    .role-label-card {
        border-radius: 1.25rem;
        background: transparent;
        border: 2px solid #e2e8f0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        color: var(--dark) !important;
    }

    .role-icon-box {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .btn-check:checked+.role-label-card {
        background: rgba(79, 70, 229, 0.03);
        border-color: var(--primary);
        box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.1);
    }

    .btn-check:checked+.role-label-card .role-icon-box {
        background-color: var(--primary) !important;
        color: white !important;
    }

    .btn-check:checked+.role-label-card .check-mark {
        opacity: 1;
        color: var(--primary);
    }

    .role-label-card:hover {
        border-color: var(--primary);
        transform: scale(1.02);
    }
</style>

<?php include "../views/layouts/footer.php"; ?>