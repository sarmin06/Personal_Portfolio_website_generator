<?php
include "../core/auth.php";
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cv_id"])) {
    $cv_id = (int) $_POST["cv_id"];
    $user_id = $_SESSION["user_id"];

    // Security: Ensure the CV belongs to the logged-in user
    $check_stmt = $conn->prepare(
        "SELECT id FROM user_cvs WHERE id=? AND user_id=?",
    );
    $check_stmt->bind_param("ii", $cv_id, $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows === 1) {
        $conn->begin_transaction();

        try {
            // Delete from all tables linked to cv_id
            $stmt1 = $conn->prepare("DELETE FROM personal_info WHERE cv_id=?");
            $stmt1->bind_param("i", $cv_id);
            $stmt1->execute();

            $stmt2 = $conn->prepare("DELETE FROM education_skills WHERE cv_id=?");
            $stmt2->bind_param("i", $cv_id);
            $stmt2->execute();

            $stmt3 = $conn->prepare("DELETE FROM user_cvs WHERE id=?");
            $stmt3->bind_param("i", $cv_id);
            $stmt3->execute();

            $conn->commit();
            header("Location: dashboard.php?success=" . urlencode("CV deleted successfully."));
        } catch (Exception $e) {
            $conn->rollback();
            header("Location: dashboard.php?error=" . urlencode("Failed to delete CV: " . $e->getMessage()));
        }
    } else {
        header("Location: dashboard.php?error=" . urlencode("Unauthorized action."));
    }
} else {
    header("Location: dashboard.php");
}
exit();
?>