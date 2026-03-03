<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$cv_id = isset($_GET["cv_id"]) ? (int) $_GET["cv_id"] : 0;

if (!$cv_id) {
    header("Location: dashboard.php");
    exit();
}

// Security: Verify ownership
$stmt = $conn->prepare("SELECT user_id FROM user_cvs WHERE id = ?");
$stmt->bind_param("i", $cv_id);
$stmt->execute();
$res = $stmt->get_result();
$cv = $res->fetch_assoc();

if (!$cv || $cv['user_id'] != $user_id) {
    header("Location: dashboard.php?error=Unauthorized");
    exit();
}

// Download logic
$filename = "CV_Export_" . $cv_id . ".html";
header("Content-Type: text/html");
header("Content-Disposition: attachment; filename=\"$filename\"");

// We use output buffering to capture the rendered output of cv.php
$_GET['cv_id'] = $cv_id; // Set the GET variable so cv.php picks it up
ob_start();
include "cv.php";
$content = ob_get_clean();

// Remove the print buttons and navbars from the downloaded version for a cleaner look
$content = preg_replace('/<nav.*?<\/nav>/s', '', $content);
$content = preg_replace('/<div class="d-flex justify-content-between align-items-center mb-4 d-print-none">.*?<\/div>/s', '', $content);
$content = str_replace('<button onclick="window.print()" class="btn btn-primary shadow-sm px-4">', '', $content);

echo $content;
exit();
