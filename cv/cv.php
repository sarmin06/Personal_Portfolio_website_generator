<?php
include "../core/auth.php";
include "../config/db.php";

$user_id = $_SESSION["user_id"];
$cv_id = isset($_GET["cv_id"]) ? (int) $_GET["cv_id"] : 0;
$is_admin_viewing = false;

if (isset($_SESSION['user_role']) && strcasecmp($_SESSION['user_role'], 'Admin') === 0) {
    $is_admin_viewing = true;
}

if (!$cv_id) {
    header("Location: dashboard.php");
    exit();
}

// 1. Fetch CV Basic Info
$stmt = $conn->prepare("SELECT * FROM user_cvs WHERE id = ?");
$stmt->bind_param("i", $cv_id);
$stmt->execute();
$cv = $stmt->get_result()->fetch_assoc();

if (!$cv) {
    header("Location: dashboard.php?error=CVNotFound");
    exit();
}

$owner_id = $cv['user_id'];
$cv_role = $cv['role'];

// Security: Only owner or admin can view
if (!$is_admin_viewing && $owner_id != $user_id) {
    header("Location: dashboard.php?error=Unauthorized");
    exit();
}

// 2. Fetch Personal Info
$stmt = $conn->prepare("SELECT * FROM personal_info WHERE cv_id = ?");
$stmt->bind_param("i", $cv_id);
$stmt->execute();
$personal = $stmt->get_result()->fetch_assoc() ?: [];

// 3. Fetch Education & Skills
$stmt = $conn->prepare("SELECT * FROM education_skills WHERE cv_id = ?");
$stmt->bind_param("i", $cv_id);
$stmt->execute();
$edu = $stmt->get_result()->fetch_assoc() ?: [];

// 4. Fetch User (Owner) info for fallbacks
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

function show($arr, $key)
{
    return htmlspecialchars($arr[$key] ?? "");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?= show($personal ?: $user, "name") ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
        }

        .cv-container {
            max-width: 850px;
            margin: 40px auto;
            background: #fff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }

        .cv-header {
            background-color: #1f2937;
            color: #fff;
            padding: 40px;
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .cv-profile-img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .cv-body {
            padding: 40px;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
        }

        .cv-sidebar {
            background-color: #f9fafb;
            padding: 20px;
            border-radius: 8px;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cv-item {
            margin-bottom: 25px;
        }

        .cv-item h5 {
            font-weight: 700;
            margin-bottom: 5px;
            color: #1f2937;
            font-size: 1.1rem;
        }

        .cv-item span {
            color: #6b7280;
            font-size: 0.9rem;
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }

        .cv-item p {
            margin-top: 5px;
            color: #4b5563;
            line-height: 1.6;
        }

        .skill-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .skill-list li {
            background: #e5e7eb;
            padding: 5px 12px;
            border-radius: 20px;
            display: inline-block;
            margin: 0 5px 8px 0;
            font-size: 0.85rem;
            color: #374151;
            font-weight: 600;
        }

        .contact-info {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .contact-info li {
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #4b5563;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .contact-info i {
            color: #4F46E5;
            font-size: 1.1rem;
        }

        .action-btns {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 1000;
        }

        .print-btn,
        .dashboard-btn,
        .success-btn {
            background: #4F46E5;
            color: #fff;
            border: none;
            padding: 15px 25px;
            border-radius: 30px;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .success-btn {
            background: #10b981;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        }

        .dashboard-btn {
            background: #6D7280;
            box-shadow: 0 4px 15px rgba(107, 114, 128, 0.4);
        }

        .print-btn:hover,
        .dashboard-btn:hover,
        .success-btn:hover {
            transform: translateY(-5px);
            filter: brightness(1.1);
            color: #fff;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .cv-container {
                margin: 0;
                box-shadow: none;
                max-width: 100%;
                border-radius: 0;
            }

            .action-btns {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .cv-body {
                grid-template-columns: 1fr;
            }

            .cv-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <div class="action-btns d-print-none">
        <a href="javascript:window.print()" class="print-btn"><i class="bi bi-printer"></i> Print / PDF</a>
        <?php if (!$is_admin_viewing): ?>
            <a href="success.php?cv_id=<?= $cv_id ?>" class="success-btn"><i class="bi bi-patch-check"></i> Back to
                Success</a>
        <?php endif; ?>
        <?php if ($is_admin_viewing): ?>
            <a href="../admin/user_cvs.php?user_id=<?= $owner_id ?>" class="dashboard-btn"><i class="bi bi-arrow-left"></i>
                Back to Admin</a>
        <?php else: ?>
            <a href="dashboard.php" class="dashboard-btn"><i class="bi bi-grid"></i> Dashboard</a>
        <?php endif; ?>
    </div>

    <div class="cv-container">
        <div class="cv-header">
            <?php if (!empty($personal['image']) && file_exists("../assets/uploads/" . $personal['image'])): ?>
                <img src="../assets/uploads/<?= show($personal, 'image') ?>" alt="Profile" class="cv-profile-img">
            <?php else: ?>
                <div
                    class="cv-profile-img d-flex justify-content-center align-items-center bg-secondary fs-1 fw-bold text-white">
                    <?= strtoupper(substr(show($personal ?: $user, 'name'), 0, 1)) ?>
                </div>
            <?php endif; ?>

            <div>
                <h1 class="display-5 fw-bold mb-1"><?= show($personal ?: $user, 'name') ?></h1>
                <p class="fs-4 text-light opacity-75 mb-0"><?= htmlspecialchars($cv_role) ?></p>
            </div>
        </div>

        <div class="cv-body">

            <!-- Left Sidebar -->
            <div class="cv-sidebar">
                <!-- Contact -->
                <div class="mb-5">
                    <h4 class="section-title">Contact</h4>
                    <ul class="contact-info">
                        <li><i class="bi bi-telephone"></i> <?= show($personal, 'phone') ?: 'N/A' ?></li>
                        <li><i class="bi bi-envelope"></i> <?= show($personal, 'email') ?: show($user, 'email') ?></li>
                        <?php if (!empty($personal['present_address'])): ?>
                            <li><i class="bi bi-geo-alt"></i> <?= nl2br(show($personal, 'present_address')) ?></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Personal Details -->
                <div class="mb-5">
                    <h4 class="section-title">Personal Details</h4>
                    <ul class="contact-info">
                        <li><strong>Nationality:</strong> <?= show($personal, 'nationality') ?: 'N/A' ?></li>
                        <?php if (!empty($personal['religion'])): ?>
                            <li><strong>Religion:</strong> <?= show($personal, 'religion') ?></li>
                        <?php endif; ?>
                        <?php if (!empty($personal['permanent_address'])): ?>
                            <li><strong>Permanent:</strong> <?= nl2br(show($personal, 'permanent_address')) ?></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Skills -->
                <?php if (!empty($edu['skills'])): ?>
                    <div class="mb-5">
                        <h4 class="section-title">Core Skills</h4>
                        <ul class="skill-list">
                            <?php
                            $skill_array = explode(',', $edu['skills']);
                            foreach ($skill_array as $s) {
                                if (trim($s))
                                    echo '<li>' . htmlspecialchars(trim($s)) . '</li>';
                            }
                            ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Languages -->
                <?php if (!empty($edu['languages'])): ?>
                    <div class="mb-5">
                        <h4 class="section-title">Languages</h4>
                        <p class="text-secondary"><?= nl2br(show($edu, 'languages')) ?></p>
                    </div>
                <?php endif; ?>

                <!-- Interests -->
                <?php if (!empty($edu['interests'])): ?>
                    <div>
                        <h4 class="section-title">Interests</h4>
                        <p class="text-secondary"><?= nl2br(show($edu, 'interests')) ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Main Content -->
            <div class="cv-main">

                <!-- Experience -->
                <?php if (!empty($edu['work_experience'])): ?>
                    <div class="mb-5">
                        <h4 class="section-title">Professional Experience</h4>
                        <div class="cv-item">
                            <p style="white-space: pre-line;"><?= show($edu, 'work_experience') ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Education -->
                <div class="mb-5">
                    <h4 class="section-title">Education</h4>

                    <?php if (!empty($edu['masters'])): ?>
                        <div class="cv-item">
                            <h5>Master's Degree</h5>
                            <span><?= show($edu, 'masters_college') ?> | Session:
                                <?= show($edu, 'masters_session') ?></span>
                            <p class="mb-0">GPA/Result: <?= show($edu, 'masters') ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($edu['honours'])): ?>
                        <div class="cv-item">
                            <h5>Bachelor's Degree / Honours</h5>
                            <span><?= show($edu, 'honours_college') ?> | Session:
                                <?= show($edu, 'honours_session') ?></span>
                            <p class="mb-0">CGPA: <?= show($edu, 'honours') ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($edu['hsc'])): ?>
                        <div class="cv-item">
                            <h5>Higher Secondary Certificate (HSC)</h5>
                            <span><?= show($edu, 'hsc_college') ?> | Session: <?= show($edu, 'hsc_session') ?></span>
                            <p class="mb-0">GPA: <?= show($edu, 'hsc') ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($edu['ssc'])): ?>
                        <div class="cv-item">
                            <h5>Secondary School Certificate (SSC)</h5>
                            <span><?= show($edu, 'ssc_college') ?> | Session: <?= show($edu, 'ssc_session') ?></span>
                            <p class="mb-0">GPA: <?= show($edu, 'ssc') ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Computer -->
                <?php if (!empty($edu['computer_proficiencies'])): ?>
                    <div class="mb-5">
                        <h4 class="section-title">Computer Proficiencies</h4>
                        <div class="cv-item">
                            <p style="white-space: pre-line;"><?= show($edu, 'computer_proficiencies') ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Role Specific Content -->
                <?php if (strcasecmp($cv_role, 'Teacher') === 0 && !empty($edu['publications'])): ?>
                    <div class="mb-5">
                        <h4 class="section-title">Publications & Research</h4>
                        <div class="cv-item">
                            <p style="white-space: pre-line;"><?= show($edu, 'publications') ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (strcasecmp($cv_role, 'Engineer') === 0 && !empty($edu['coding_profile'])): ?>
                    <div class="mb-5">
                        <h4 class="section-title">Coding Profiles & Portfolio</h4>
                        <div class="cv-item">
                            <p style="white-space: pre-line;"><?= show($edu, 'coding_profile') ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- References -->
                <?php if (!empty($edu['reference1'])): ?>
                    <div class="mb-5">
                        <h4 class="section-title">References</h4>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="cv-item mb-0">
                                    <p style="white-space: pre-line;"><?= show($edu, 'reference1') ?></p>
                                </div>
                            </div>
                            <?php if (!empty($edu['reference2'])): ?>
                                <div class="col-12">
                                    <div class="cv-item mb-0">
                                        <p style="white-space: pre-line;"><?= show($edu, 'reference2') ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

</body>

</html>