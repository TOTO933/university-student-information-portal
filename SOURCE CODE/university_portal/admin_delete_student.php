<?php
session_start();
require 'db.php';

// Only administrators can delete student records
if (
    !isset($_SESSION['student_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: login.php");
    exit();
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: students.php");
    exit();
}

// Check the security token
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die("Invalid request. Please go back and try again.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid student ID.");
}

// Delete only student accounts, never administrator accounts
$stmt = $conn->prepare(
    "DELETE FROM students WHERE id = :id AND role = 'student'"
);

$stmt->execute([':id' => $id]);

// Return to student records
header("Location: students.php");
exit();
?>