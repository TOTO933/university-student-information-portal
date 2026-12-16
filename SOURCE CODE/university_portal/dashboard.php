```php
<?php
session_start();

require 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare(
    "SELECT * FROM students WHERE id = :id"
);

$stmt->execute([':id' => $student_id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard-container">

    <h1>Student Dashboard</h1>

    <h2>
        Welcome,
        <?php echo htmlspecialchars($student['full_name']); ?>
    </h2>

    <h3>My Student Profile</h3>

    <table>
        <tr>
            <th>Student Number</th>
            <td><?php echo htmlspecialchars($student['student_number']); ?></td>
        </tr>

        <tr>
            <th>Full Name</th>
            <td><?php echo htmlspecialchars($student['full_name']); ?></td>
        </tr>

        <tr>
            <th>Gender</th>
            <td><?php echo htmlspecialchars($student['gender']); ?></td>
        </tr>

        <tr>
            <th>Date of Birth</th>
            <td><?php echo htmlspecialchars($student['date_of_birth']); ?></td>
        </tr>

        <tr>
            <th>Phone Number</th>
            <td><?php echo htmlspecialchars($student['phone_number']); ?></td>
        </tr>

        <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($student['email']); ?></td>
        </tr>

        <tr>
            <th>Address</th>
            <td><?php echo htmlspecialchars($student['address']); ?></td>
        </tr>

        <tr>
            <th>Faculty</th>
            <td><?php echo htmlspecialchars($student['faculty']); ?></td>
        </tr>

        <tr>
            <th>Programme</th>
            <td><?php echo htmlspecialchars($student['programme']); ?></td>
        </tr>

        <tr>
            <th>Year Admitted</th>
            <td><?php echo htmlspecialchars($student['year_admitted']); ?></td>
        </tr>

        <tr>
            <th>Year of Study</th>
            <td><?php echo htmlspecialchars($student['year_of_study']); ?></td>
        </tr>
    </table>

    <br>

    <a href="edit_profile.php">Edit My Profile</a>

    <br><br>

    <a href="students.php">View Student Records</a>

    <br><br>

    <a href="logout.php">Logout</a>

</div>

</body>
</html>
```