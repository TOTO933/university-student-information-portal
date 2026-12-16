```php
<?php
session_start();
require 'db.php';

// Only administrators can edit student records
if (
    !isset($_SESSION['student_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: login.php");
    exit();
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid student ID.");
}

$stmt = $conn->prepare(
    "SELECT * FROM students WHERE id = :id AND role = 'student'"
);
$stmt->execute([':id' => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student record not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_number = trim($_POST['student_number']);
    $full_name = trim($_POST['full_name']);
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $phone_number = trim($_POST['phone_number']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $faculty = trim($_POST['faculty']);
    $programme = trim($_POST['programme']);
    $year_admitted = (int) $_POST['year_admitted'];
    $year_of_study = (int) $_POST['year_of_study'];

    if (
        $student_number === '' || $full_name === '' ||
        $gender === '' || $date_of_birth === '' ||
        $phone_number === '' || $email === '' ||
        $address === '' || $faculty === '' ||
        $programme === '' || $year_admitted < 2015 ||
        $year_of_study < 1 || $year_of_study > 6
    ) {
        $message = "Please enter valid information in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        try {
            $update = $conn->prepare(
                "UPDATE students SET
                    student_number = :student_number,
                    full_name = :full_name,
                    gender = :gender,
                    date_of_birth = :date_of_birth,
                    phone_number = :phone_number,
                    email = :email,
                    address = :address,
                    faculty = :faculty,
                    programme = :programme,
                    year_admitted = :year_admitted,
                    year_of_study = :year_of_study
                 WHERE id = :id AND role = 'student'"
            );

            $update->execute([
                ':student_number' => $student_number,
                ':full_name' => $full_name,
                ':gender' => $gender,
                ':date_of_birth' => $date_of_birth,
                ':phone_number' => $phone_number,
                ':email' => $email,
                ':address' => $address,
                ':faculty' => $faculty,
                ':programme' => $programme,
                ':year_admitted' => $year_admitted,
                ':year_of_study' => $year_of_study,
                ':id' => $id
            ]);

            $message = "Student record updated successfully!";

            $stmt->execute([':id' => $id]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $message = "Student number or email is already in use.";
            } else {
                $message = "Unable to update the student record.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student Record</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h2>Edit Student Record</h2>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Student Number</label>
        <input type="text" name="student_number"
            value="<?php echo htmlspecialchars($student['student_number']); ?>" required>

        <label>Full Name</label>
        <input type="text" name="full_name"
            value="<?php echo htmlspecialchars($student['full_name']); ?>" required>

        <label>Gender</label>
        <select name="gender" required>
            <?php foreach (['Female', 'Male', 'Prefer not to say'] as $option): ?>
                <option value="<?php echo $option; ?>"
                    <?php if ($student['gender'] === $option) echo 'selected'; ?>>
                    <?php echo $option; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth"
            value="<?php echo htmlspecialchars($student['date_of_birth']); ?>" required>

        <label>Phone Number</label>
        <input type="tel" name="phone_number"
            value="<?php echo htmlspecialchars($student['phone_number']); ?>" required>

        <label>Email Address</label>
        <input type="email" name="email"
            value="<?php echo htmlspecialchars($student['email']); ?>" required>

        <label>Address</label>
        <textarea name="address" required><?php echo htmlspecialchars($student['address']); ?></textarea>

        <label>Faculty</label>
        <input type="text" name="faculty"
            value="<?php echo htmlspecialchars($student['faculty']); ?>" required>

        <label>Academic Programme</label>
        <input type="text" name="programme"
            value="<?php echo htmlspecialchars($student['programme']); ?>" required>

        <label>Year Admitted</label>
        <input type="number" name="year_admitted" min="2015" max="<?php echo date('Y'); ?>"
            value="<?php echo htmlspecialchars($student['year_admitted']); ?>" required>

        <label>Year of Study</label>
        <select name="year_of_study" required>
            <?php for ($year = 1; $year <= 6; $year++): ?>
                <option value="<?php echo $year; ?>"
                    <?php if ((int)$student['year_of_study'] === $year) echo 'selected'; ?>>
                    Year <?php echo $year; ?>
                </option>
            <?php endfor; ?>
        </select>

        <button type="submit">Save Student Changes</button>

    </form>

    <p><a href="students.php">Back to Student Records</a></p>

</div>

</body>
</html>
```