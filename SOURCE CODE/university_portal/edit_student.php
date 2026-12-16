
<?php
session_start();
require 'db.php';

// Check whether the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Get the student ID from the URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid student ID.");
}

// Retrieve the selected student
$stmt = $conn->prepare(
    "SELECT * FROM students WHERE id = ?"
);

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student record not found.");
}

$message = "";

// Update student information
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_number = trim($_POST['student_number']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $programme = trim($_POST['programme']);

    if (
        empty($student_number) ||
        empty($full_name) ||
        empty($email) ||
        empty($programme)
    ) {
        $message = "Please fill in all fields.";

    } else {

        try {
            $update = $conn->prepare(
                "UPDATE students
                 SET student_number = ?,
                     full_name = ?,
                     email = ?,
                     programme = ?
                 WHERE id = ?"
            );

            $update->execute([
                $student_number,
                $full_name,
                $email,
                $programme,
                $id
            ]);

            header("Location: students.php");
            exit();

        } catch (PDOException $e) {
            $message = "Update failed. Check whether the student number or email is already in use.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Student Information</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h1>Edit Student Information</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Student Number</label>

        <input type="text"
               name="student_number"
               value="<?php echo htmlspecialchars($student['student_number']); ?>"
               required>

        <label>Full Name</label>

        <input type="text"
               name="full_name"
               value="<?php echo htmlspecialchars($student['full_name']); ?>"
               required>

        <label>Email Address</label>

        <input type="email"
               name="email"
               value="<?php echo htmlspecialchars($student['email']); ?>"
               required>

        <label>Academic Programme</label>

        <input type="text"
               name="programme"
               value="<?php echo htmlspecialchars($student['programme']); ?>"
               required>

        <button type="submit" class="btn">
            Update Student
        </button>

    </form>

    <br>

    <a href="students.php">Back to Student Records</a>

</div>

</body>
</html>
