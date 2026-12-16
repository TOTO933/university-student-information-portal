```php
<?php
session_start();
require 'db.php';

// Only existing administrators can create admin accounts
if (
    !isset($_SESSION['student_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: admin_login.php");
    exit();
}

// Create security token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify security token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please try again.";
    } else {

        $admin_id = trim($_POST['admin_id'] ?? '');
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (
            $admin_id === '' ||
            $full_name === '' ||
            $email === '' ||
            $password === ''
        ) {
            $error = "Please fill in all fields.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";

        } elseif (strlen($password) < 8) {
            $error = "Password must contain at least 8 characters.";

        } else {

            try {
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare(
                    "INSERT INTO students
                    (student_number, full_name, email, programme, password, role)
                    VALUES
                    (:admin_id, :full_name, :email, 'Administration',
                     :password, 'admin')"
                );

                $stmt->execute([
                    ':admin_id' => $admin_id,
                    ':full_name' => $full_name,
                    ':email' => $email,
                    ':password' => $hashed_password
                ]);

                $message = "Administrator account created successfully!";

            } catch (PDOException $e) {
                if ($e->getCode() == '23000') {
                    $error = "This administrator ID or email already exists.";
                } else {
                    $error = "Unable to create the account. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Administrator Account</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h1>Create Administrator Account</h1>

    <p>Register a new administrator for the University Portal.</p>

    <?php if ($message !== ""): ?>
        <p style="color:green;">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
        >

        <label>Administrator ID</label>

        <input
            type="text"
            name="admin_id"
            placeholder="Enter administrator ID"
            required
        >

        <label>Full Name</label>

        <input
            type="text"
            name="full_name"
            placeholder="Enter full name"
            required
        >

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            placeholder="Enter email address"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="At least 8 characters"
            minlength="8"
            required
        >

        <button type="submit">Create Administrator</button>

    </form>

    <p>
        <a href="admin_dashboard.php">Back to Admin Dashboard</a>
    </p>

</div>

</body>
</html>
```