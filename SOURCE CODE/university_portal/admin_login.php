```php
<?php
session_start();
require 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $admin_id = trim($_POST['admin_id']);
    $password = $_POST['password'];

    // Find administrator account only
    $stmt = $conn->prepare(
        "SELECT * FROM students
         WHERE student_number = :admin_id
         AND role = 'admin'"
    );

    $stmt->execute([':admin_id' => $admin_id]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify administrator password
    if ($admin && password_verify($password, $admin['password'])) {

        session_regenerate_id(true);

        $_SESSION['student_id'] = $admin['id'];
        $_SESSION['student_name'] = $admin['full_name'];
        $_SESSION['student_number'] = $admin['student_number'];
        $_SESSION['role'] = 'admin';

        header("Location: admin_dashboard.php");
        exit();

    } else {
        $error = "Invalid administrator ID or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Administrator Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h1>University Portal</h1>

    <h2>Administrator Login</h2>

    <p>Access the administration section of the portal.</p>

    <?php if ($error != ""): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Administrator ID</label>

        <input
            type="text"
            name="admin_id"
            placeholder="Enter your administrator ID"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <button type="submit">Admin Login</button>

    </form>

    <p>
        <a href="index.php">Back to Home</a>
    </p>

</div>

</body>
</html>
```