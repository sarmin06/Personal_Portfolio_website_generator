<?php
include "../core/admin_auth.php";
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["user_id"])) {
    $user_id = (int) $_POST["user_id"];

    // Safety check: Cannot delete self
    if ($user_id === $_SESSION["user_id"]) {
        header(
            "Location: index.php?error=" .
            urlencode("You cannot delete your own admin account."),
        );
        exit();
    }

    // 1. Get user's email first
    $stmt = $conn->prepare("SELECT email FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $email = $user["email"];

        $conn->begin_transaction();

        try {
            // 2. Delete from personal_info using email
            $stmt1 = $conn->prepare("DELETE FROM personal_info WHERE email=?");
            $stmt1->bind_param("s", $email);
            $stmt1->execute();

            // 3. Delete from education_skills using user_id
            $stmt2 = $conn->prepare(
                "DELETE FROM education_skills WHERE user_id=?",
            );
            $stmt2->bind_param("i", $user_id);
            $stmt2->execute();

            // 4. Delete from users using user_id
            $stmt3 = $conn->prepare("DELETE FROM users WHERE id=?");
            $stmt3->bind_param("i", $user_id);
            $stmt3->execute();

            $conn->commit();
            header(
                "Location: index.php?success=" .
                urlencode("User deleted successfully."),
            );
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            header(
                "Location: index.php?error=" .
                urlencode("Failed to delete user. Please try again."),
            );
            exit();
        }
    } else {
        header("Location: index.php?error=" . urlencode("User not found."));
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>