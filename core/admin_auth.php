<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    strcasecmp($_SESSION["user_role"], "Admin") !== 0
) {
    header("Location: ../auth/login.php");
    exit();
}
?>