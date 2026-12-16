```php
<?php
session_start();
require 'db.php';

// Allow administrators only
if (
    !isset($_SESSION['student_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: login.php");
    exit();
}

// Generate security token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Search students
$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM students WHERE role = 'student'";

if ($search !== '') {
    $sql .= " AND (
        student_number LIKE :search OR
        full_name LIKE :search OR
        email LIKE :search OR
        programme LIKE :search
    )";
}

$sql .= " ORDER BY full_name ASC";

$stmt = $conn->prepare($sql);

if ($search !== '') {
    $stmt->execute([':search' => "%$search%"]);
} else {
    $stmt->execute();
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard-container">

    <h1>Student Records Management</h1>

    <p>View, search, edit and delete student records.</p>

    <form method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search by student number, name, email or programme"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search</button>

        <a href="students.php">Clear Search</a>

    </form>

    <h3>Total Students Found: <?php echo count($students); ?></h3>

    <div style="overflow-x:auto;">

        <table>

            <tr>
                <th>Student Number</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Date of Birth</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Address</th>
                <th>Faculty</th>
                <th>Programme</th>
                <th>Year Admitted</th>
                <th>Year of Study</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($students as $student): ?>

            <tr>

                <td><?php echo htmlspecialchars($student['student_number']); ?></td>

                <td><?php echo htmlspecialchars($student['full_name']); ?></td>

                <td><?php echo htmlspecialchars($student['gender'] ?? ''); ?></td>

                <td><?php echo htmlspecialchars($student['date_of_birth'] ?? ''); ?></td>

                <td><?php echo htmlspecialchars($student['phone_number'] ?? ''); ?></td>

                <td><?php echo htmlspecialchars($student['email']); ?></td>

                <td><?php echo htmlspecialchars($student['address'] ?? ''); ?></td>

                <td><?php echo htmlspecialchars($student['faculty'] ?? ''); ?></td>

                <td><?php echo htmlspecialchars($student['programme']); ?></td>

                <td><?php echo htmlspecialchars($student['year_admitted'] ?? ''); ?></td>

                <td><?php echo htmlspecialchars($student['year_of_study'] ?? ''); ?></td>

                <td>

                    <a href="admin_edit_student.php?id=<?php echo (int)$student['id']; ?>">
                        Edit
                    </a>

                    <form method="POST"
                          action="admin_delete_student.php"
                          onsubmit="return confirm('Are you sure you want to delete this student record?');">

                        <input
                            type="hidden"
                            name="id"
                            value="<?php echo (int)$student['id']; ?>"
                        >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                        >

                        <button type="submit">Delete</button>

                    </form>

                </td>

            </tr>

            <?php endforeach; ?>

            <?php if (count($students) === 0): ?>

            <tr>
                <td colspan="12">No student records found.</td>
            </tr>

            <?php endif; ?>

        </table>

    </div>

    <br>

    <a href="admin_dashboard.php">Back to Admin Dashboard</a>

    <br><br>

    <a href="logout.php">Logout</a>

</div>

</body>
</html>
```