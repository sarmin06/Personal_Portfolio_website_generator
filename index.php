<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Builder | Professional Resume Maker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-section {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }

        .hero-glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 2rem;
            padding: 4rem;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top gradient-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="index.php">
                <i class="bi bi-file-earmark-person-fill text-primary"></i> CV Builder
            </a>
            <div class="ms-auto">
                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="auth/logout.php" class="btn btn-outline-light btn-sm px-4">Logout</a>
                <?php else: ?>
                    <a href="auth/login.php" class="btn btn-outline-light btn-sm px-4 me-2">Login</a>
                    <a href="auth/register.php" class="btn btn-primary btn-sm px-4">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
                    <h1 class="display-3 fw-bold mb-3 text-dark">
                        Build Your Professional <span class="text-primary">Future</span> Today.
                    </h1>
                    <p class="lead text-secondary mb-5">
                        Create stunning, professional resumes in minutes with our AI-powered builder. Multiple roles,
                        multiple layouts, and 100% free.
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                        <?php if (isset($_SESSION["user_id"])): ?>
                            <?php if (isset($_SESSION["user_role"]) && strcasecmp($_SESSION["user_role"], "Admin") === 0): ?>
                                <a href="admin/index.php" class="btn btn-primary btn-lg px-5 shadow">
                                    Admin Panel <i class="bi bi-speedometer2 ms-2"></i>
                                </a>
                            <?php else: ?>
                                <a href="cv/dashboard.php" class="btn btn-primary btn-lg px-5 shadow">
                                    Go to Dashboard <i class="bi bi-grid-fill ms-2"></i>
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="auth/register.php" class="btn btn-primary btn-lg px-5 shadow">
                                Get Started Free <i class="bi bi-rocket-takeoff ms-2"></i>
                            </a>
                            <a href="auth/login.php" class="btn btn-outline-primary btn-lg px-5">
                                Sign In
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card p-4 position-relative overflow-hidden">
                        <div class="position-absolute top-0 end-0 p-3 opacity-10">
                            <i class="bi bi-file-earmark-person" style="font-size: 10rem;"></i>
                        </div>
                        <div class="p-4">
                            <h3 class="mb-4">Why choose us?</h3>
                            <ul class="list-unstyled">
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill text-primary me-3 fs-4"></i>
                                    <span>Multiple CVs for different job roles.</span>
                                </li>
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill text-primary me-3 fs-4"></i>
                                    <span>Clean, ATS-friendly PDF exports.</span>
                                </li>
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill text-primary me-3 fs-4"></i>
                                    <span>Secure data management.</span>
                                </li>
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill text-primary me-3 fs-4"></i>
                                    <span>Completely free to use.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 border-top bg-white">
        <div class="container">
            <p class="text-muted mb-0">&copy; <?php echo date("Y"); ?> CV Builder. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>