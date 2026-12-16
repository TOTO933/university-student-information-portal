
<?php
session_start();
require 'db.php';

// Check whether the student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: students.php");
    exit();
}

// Get the record ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

// For now, students can only delete their own records
if (!$id || $id != $_SESSION['student_id']) {
    die("You are not authorized to delete this record.");
}

// Delete the student's record
$stmt = $conn->prepare(
    "DELETE FROM students WHERE id = ?"
);

$stmt->execute([$id]);

// End the session after account deletion
$_SESSION = [];
session_destroy();

// Return to login
header("Location: login.php");
exit();
?>
