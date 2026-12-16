```php
<?php
session_start();
require 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_number = trim($_POST['student_number']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM students
            WHERE student_number = :student_number
            AND role = 'student'";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':student_number' => $student_number
    ]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student && password_verify($password, $student['password'])) {

        session_regenerate_id(true);

        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['full_name'];
        $_SESSION['student_number'] = $student['student_number'];
        $_SESSION['role'] = 'student';

        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Invalid student number or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - UNIPORTAL</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4efff;
            margin: 0;
            padding: 40px 15px;
        }

        .login-container {
            background: white;
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h1 {
            color: #59358c;
            text-align: center;
        }

        h2 {
            color: #333;
        }

        p {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 22px;
            color: #59358c;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #59358c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #43236f;
        }

        .error {
            color: #b00020;
            background: #ffe8ec;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
        }

        a {
            color: #59358c;
        }
    </style>
</head>

<body>

<div class="login-container">

    <h1>UNIPORTAL</h1>

    <h2>Student Login</h2>

    <p>Enter your student account details below.</p>

    <?php if ($error != ""): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Student Number</label>
        <input type="text" name="student_number"
               placeholder="Enter your student number"
               required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Enter your password"
               required>

        <button type="submit">Login</button>

    </form>

    <p>Don't have an account?
        <a href="register.php">Register here</a>
    </p>

    <p><a href="index.php">Back to Home</a></p>

</div>

</body>
</html>
```