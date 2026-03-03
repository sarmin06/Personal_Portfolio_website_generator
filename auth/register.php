<?php
include "../config/db.php";
session_start();

$error = "";

if (isset($_POST["register"])) {
    $name = trim($_POST["name"] ?? "");
    $email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"] ?? "";
    $role = trim($_POST["role"] ?? "");

    // Allowed roles
    $allowed_roles = ["Student", "Teacher", "Engineer"];

    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (!in_array($role, $allowed_roles)) {
        $error = "Invalid professional role selected!";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)",
            );
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

            if ($stmt->execute()) {
                $_SESSION["registered"] = "Account created successfully. Please login.";
                header("Location: login.php");
                exit();
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<?php include "../views/layouts/header.php"; ?>

<div class="auth-wrapper">
    <div class="auth-container">
        <!-- Left Side: Visual / Brand -->
        <div class="auth-side-brand d-none d-lg-flex">
            <div class="auth-brand-content text-white">
                <div class="mb-4">
                    <i class="bi bi-rocket-takeoff-fill display-1"></i>
                </div>
                <h1 class="display-5 fw-bold mb-3">Start your future with us.</h1>
                <p class="lead opacity-75">Create an account and start building professional, high-impact resumes in
                    minutes.</p>

                <div class="mt-5 pt-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle-fill me-3 fs-4 text-white"></i>
                        <span>Completely Free to Use</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle-fill me-3 fs-4 text-white"></i>
                        <span>Multiple Layout Options</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-3 fs-4 text-white"></i>
                        <span>Role-Based Smart Templates</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Register Form -->
        <div class="auth-side-form">
            <div class="form-container">
                <div class="text-center mb-5 d-lg-none">
                    <i class="bi bi-file-earmark-person-fill text-primary display-4 mb-3"></i>
                </div>

                <h2 class="fw-bold mb-2">Create Account</h2>
                <p class="text-secondary mb-5">Join our community of professionals</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-person text-secondary"></i></span>
                            <input type="text" name="name" class="form-control border-start-0 ps-0"
                                placeholder="Full Name" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-envelope text-secondary"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 ps-0"
                                placeholder="Email Address" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-lock text-secondary"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-0"
                                placeholder="Password" required>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold">Professional Role</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-briefcase text-secondary"></i></span>
                            <select name="role" class="form-select border-start-0 ps-0" required>
                                <option value="">Choose your path...</option>
                                <option value="Student">Student / Fresher</option>
                                <option value="Teacher">Educator / Teacher</option>
                                <option value="Engineer">Software Engineer</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" name="register" class="btn btn-primary w-100 btn-lg shadow-sm mb-4">
                        Sign Up Free <i class="bi bi-arrow-right ms-2"></i>
                    </button>

                    <p class="text-center text-muted mb-0">
                        Already have an account? <a href="login.php"
                            class="text-primary fw-bold text-decoration-none">Sign in here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        padding-top: 0 !important;
    }

    .navbar {
        display: none;
    }

    .auth-wrapper {
        min-height: 100vh;
        display: flex;
        background: #fff;
    }

    .auth-container {
        display: flex;
        width: 100%;
        flex-direction: row;
    }

    .auth-side-brand {
        flex: 1.2;
        background: linear-gradient(135deg, var(--primary), #4338ca);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5rem;
        position: relative;
        overflow: hidden;
    }

    .auth-side-brand::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    }

    .auth-side-form {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem;
        background: rgba(248, 250, 252, 0.95);
        backdrop-filter: blur(10px);
    }

    .form-container {
        width: 100%;
        max-width: 400px;
        animation: fadeIn 0.8s ease-out;
    }

    .auth-brand-content {
        max-width: 500px;
    }
</style>

<?php include "../views/layouts/footer.php"; ?>