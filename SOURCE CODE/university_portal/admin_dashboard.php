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
    header("Location: admin_login.php");
    exit();
}

// Get administrator details
$stmt = $conn->prepare(
    "SELECT full_name, student_number, email
     FROM students
     WHERE id = :id AND role = 'admin'"
);

$stmt->execute([':id' => $_SESSION['student_id']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    session_destroy();
    header("Location: admin_login.php");
    exit();
}

// Count students
$stmt = $conn->query(
    "SELECT COUNT(*) FROM students WHERE role = 'student'"
);
$total_students = $stmt->fetchColumn();

// Count programmes
$stmt = $conn->query(
    "SELECT COUNT(DISTINCT programme)
     FROM students WHERE role = 'student'"
);
$total_programmes = $stmt->fetchColumn();

// Count administrators
$stmt = $conn->query(
    "SELECT COUNT(*) FROM students WHERE role = 'admin'"
);
$total_admins = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Administrator Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard-container">

    <h1>Administrator Dashboard</h1>

    <h2>
        Welcome, <?php echo htmlspecialchars($admin['full_name']); ?>!
    </h2>

    <p>You are logged in as an <strong>Administrator</strong>.</p>

    <hr>

    <h3>Administrator Account Information</h3>

    <table>
        <tr>
            <th>Account Type</th>
            <td>Administrator</td>
        </tr>

        <tr>
            <th>Full Name</th>
            <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
        </tr>

        <tr>
            <th>Administrator ID</th>
            <td><?php echo htmlspecialchars($admin['student_number']); ?></td>
        </tr>

        <tr>
            <th>Email Address</th>
            <td><?php echo htmlspecialchars($admin['email']); ?></td>
        </tr>
    </table>

    <hr>

    <h3>Portal Statistics</h3>

    <table>
        <tr>
            <th>Total Registered Students</th>
            <td><?php echo $total_students; ?></td>
        </tr>

        <tr>
            <th>Available Programmes</th>
            <td><?php echo $total_programmes; ?></td>
        </tr>

        <tr>
            <th>Total Administrators</th>
            <td><?php echo $total_admins; ?></td>
        </tr>
    </table>

    <hr>

    <h3>Administrator Functions</h3>

    <p>
        <a href="students.php">View and Manage Student Records</a>
    </p>

    <p>
        <a href="create_admin.php">Create Administrator Account</a>
    </p>

    <p>
        <a href="index.php">Visit Homepage</a>
    </p>

    <p>
        <a href="logout.php">Logout</a>
    </p>

</div>

</body>
</html>
```