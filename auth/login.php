<?php
session_start();
include "../config/db.php";

// Redirect if already logged in
if (isset($_SESSION["user_id"])) {
    if (strcasecmp($_SESSION["user_role"], "Admin") === 0) {
        header("Location: ../admin/index.php");
    } else {
        header("Location: ../cv/dashboard.php");
    }
    exit();
}

$error = "";
$success = "";

if (isset($_SESSION["registered"])) {
    $success = $_SESSION["registered"];
    unset($_SESSION["registered"]);
}

if (isset($_POST["login"])) {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_role"] = $user["role"];

                if (strcasecmp($user["role"], "Admin") === 0) {
                    header("Location: ../admin/index.php");
                } else {
                    header("Location: ../cv/dashboard.php");
                }
                exit();
            } else {
                $error = "Invalid Password!";
            }
        } else {
            $error = "User not found!";
        }
    }
}
include "../views/layouts/header.php";
?>


<div class="auth-wrapper">
    <div class="auth-container">
        <!-- Left Side: Visual / Brand -->
        <div class="auth-side-brand d-none d-lg-flex">
            <div class="auth-brand-content text-white">
                <div class="mb-4">
                    <i class="bi bi-file-earmark-person-fill display-1"></i>
                </div>
                <h1 class="display-5 fw-bold mb-3">Welcome Back to CV Builder</h1>
                <p class="lead opacity-75">Your professional journey continues here. Build, edit, and export your
                    resumes with ease.</p>

                <div class="mt-5 pt-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle-fill me-3 fs-4 text-white"></i>
                        <span>Secure Account Access</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-3 fs-4 text-white"></i>
                        <span>Real-time CV Management</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="auth-side-form">
            <div class="form-container">
                <div class="text-center mb-5 d-lg-none">
                    <i class="bi bi-file-earmark-person-fill text-primary display-4 mb-3"></i>
                </div>

                <h2 class="fw-bold mb-2">Login</h2>
                <p class="text-secondary mb-5">Please enter your credentials to access your account</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success border-0 shadow-sm mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-envelope text-secondary"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 ps-0"
                                placeholder="Email Address" required>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="d-flex justify-content-between">
                            <label class="form-label fw-semibold">Password</label>
                            <a href="#" class="text-primary small text-decoration-none fw-bold">Forgot?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-key text-secondary"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-0"
                                placeholder="Password" required>
                        </div>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary w-100 btn-lg shadow-sm mb-4">
                        Login Now <i class="bi bi-arrow-right ms-2"></i>
                    </button>

                    <p class="text-center text-muted mb-0">
                        Don't have an account? <a href="register.php"
                            class="text-primary fw-bold text-decoration-none">Sign up free</a>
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

    /* Hide navbar on auth pages for cleaner look */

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