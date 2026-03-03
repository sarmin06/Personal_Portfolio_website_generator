<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>CV Builder | Professional Resume Maker</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top gradient-navbar shadow-sm">
        <div class="container py-2">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="../index.php">
                <i class="bi bi-file-earmark-person-fill text-primary me-2"></i>
                <span>CV Builder</span>
            </a>

            <?php if (isset($_SESSION["user_id"])): ?>
                <div class="ms-auto d-flex align-items-center">
                    <?php if (isset($_SESSION["user_role"]) && strcasecmp($_SESSION["user_role"], "Admin") === 0): ?>
                        <a href="../admin/index.php" class="btn btn-sm btn-info me-3 text-white rounded-pill px-3 shadow-sm">
                            <i class="bi bi-speedometer2 me-1"></i> Admin
                        </a>
                    <?php endif; ?>

                    <div class="user-profile-spot me-3 d-none d-sm-flex align-items-center">
                        <div class="bg-primary rounded-circle p-1 me-2"
                            style="width:32px; height:32px; display:flex; align-items:center; justify-content:center;">
                            <i class="bi bi-person text-white"></i>
                        </div>
                        <span class="text-white small fw-bold">
                            <?php echo htmlspecialchars($_SESSION["user_name"] ?? "User"); ?>
                        </span>
                    </div>

                    <a href="../auth/logout.php" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <!-- ADD THIS -->
    <main class="container py-5">