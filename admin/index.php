<?php
include "../core/admin_auth.php";
include "../config/db.php";
include "../views/layouts/header.php";

// Fetch all users except Admin
$stmt = $conn->query(
    "SELECT u.id, u.name, u.email, u.role, u.created_at, COUNT(c.id) as cv_count 
     FROM users u 
     LEFT JOIN user_cvs c ON u.id = c.user_id 
     WHERE u.role != 'Admin' OR u.role IS NULL 
     GROUP BY u.id 
     ORDER BY u.created_at DESC",
);
$users = $stmt->fetch_all(MYSQLI_ASSOC);
?>

<div class="pt-5">
    <div class="row align-items-end mb-5">
        <div class="col">
            <h1 class="display-5 fw-bold text-dark mb-2 text-gradient">Admin Control Center</h1>
            <p class="text-secondary mb-0">Monitor user activity and manage CV documents across the platform.</p>
        </div>
        <div class="col-auto">
            <div class="glass-card px-4 py-2 border-primary border-opacity-25"
                style="border-left: 5px solid var(--primary) !important;">
                <span class="text-gradient fw-bold fs-4"><?php echo count($users); ?></span>
                <span class="text-secondary small ms-2">Registered Users</span>
            </div>
        </div>
    </div>

    <?php if (isset($_GET["success"])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlspecialchars($_GET["success"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET["error"])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($_GET["error"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="glass-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th class="ps-4 py-3 text-secondary small text-uppercase fw-bold">User</th>
                        <th class="py-3 text-secondary small text-uppercase fw-bold">CVs Managed</th>
                        <th class="py-3 text-secondary small text-uppercase fw-bold">Join Date</th>
                        <th class="pe-4 py-3 text-end text-secondary small text-uppercase fw-bold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="ps-4 py-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="bi bi-person text-primary fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($u["name"] ?: "N/A"); ?>
                                            </div>
                                            <div class="small text-secondary"><?php echo htmlspecialchars($u["email"]); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                        <i class="bi bi-file-earmark-text me-1"></i> <?php echo $u["cv_count"]; ?> Resumes
                                    </span>
                                </td>
                                <td class="text-secondary small">
                                    <?php echo date("M j, Y", strtotime($u["created_at"])); ?>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="user_cvs.php?user_id=<?php echo $u["id"]; ?>"
                                        class="btn btn-primary btn-sm px-3 shadow-sm me-2">
                                        <i class="bi bi-folder2-open me-1"></i> Manage CVs
                                    </a>
                                    <button class="btn btn-outline-danger btn-sm px-3"
                                        onclick="confirmDelete(<?php echo $u["id"]; ?>)">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <i class="bi bi-people text-secondary display-1 mb-3"></i>
                                <h5 class="text-secondary">No registered users found</h5>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" action="delete_user.php" style="display: none;">
    <input type="hidden" name="user_id" id="deleteUserId">
</form>

<script>
    function confirmDelete(userId) {
        if (confirm("Are you sure? This will permanently delete the user and all their associated CVs.")) {
            document.getElementById('deleteUserId').value = userId;
            document.getElementById('deleteForm').submit();
        }
    }
</script>

<?php include "../views/layouts/footer.php"; ?>