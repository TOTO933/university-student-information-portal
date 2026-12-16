```php
<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_number = trim($_POST['student_number']);
    $full_name = trim($_POST['full_name']);
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $phone_number = trim($_POST['phone_number']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $faculty = $_POST['faculty'];
    $programme = $_POST['programme'];
    $year_admitted = $_POST['year_admitted'];
    $year_of_study = $_POST['year_of_study'];
    $password = $_POST['password'];

    if (
        empty($student_number) || empty($full_name) ||
        empty($gender) || empty($date_of_birth) ||
        empty($phone_number) || empty($email) ||
        empty($address) || empty($faculty) ||
        empty($programme) || empty($year_admitted) ||
        empty($year_of_study) || empty($password)
    ) {
        $message = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO students
            (student_number, full_name, gender, date_of_birth,
             phone_number, email, address, faculty, programme,
             year_admitted, year_of_study, password)
            VALUES
            (:student_number, :full_name, :gender, :date_of_birth,
             :phone_number, :email, :address, :faculty, :programme,
             :year_admitted, :year_of_study, :password)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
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
                ':password' => $hashed_password
            ]);

            $message = "Registration successful! You can now log in.";

        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "Student number or email already exists.";
            } else {
                $message = "Registration failed. Please check your database.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h2>Student Registration</h2>
    <p>Enter your personal and academic information.</p>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Student Number</label>
        <input type="text" name="student_number" required>

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Female">Female</option>
            <option value="Male">Male</option>
            <option value="Prefer not to say">Prefer not to say</option>
        </select>

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" required>

        <label>Phone Number</label>
        <input type="tel" name="phone_number"
               placeholder="e.g. 0712345678" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Address</label>
        <textarea name="address" required></textarea>

        <label>Faculty</label>
        <select name="faculty" required>
            <option value="">Select Faculty</option>
            <option value="Faculty of Computing and Information Technology">
                Faculty of Computing and Information Technology
            </option>
            <option value="Faculty of Engineering">
                Faculty of Engineering
            </option>
            <option value="Faculty of Business and Management Studies">
                Faculty of Business and Management Studies
            </option>
            <option value="Faculty of Science">
                Faculty of Science
            </option>
        </select>

        <label>Academic Programme</label>
        <select name="programme" required>
            <option value="">Select Programme</option>
            <option value="Bachelor of Science in Computer Science">
                Bachelor of Science in Computer Science
            </option>
            <option value="Bachelor of Science in Information Technology">
                Bachelor of Science in Information Technology
            </option>
            <option value="Bachelor of Business Information Technology">
                Bachelor of Business Information Technology
            </option>
            <option value="Bachelor of Science in Mathematics">
                Bachelor of Science in Mathematics
            </option>
            <option value="Bachelor of Science in Statistics">
                Bachelor of Science in Statistics
            </option>
        </select>

        <label>Year Admitted</label>
        <select name="year_admitted" required>
            <option value="">Select Admission Year</option>
            <?php for ($year = date("Y"); $year >= 2015; $year--): ?>
                <option value="<?php echo $year; ?>">
                    <?php echo $year; ?>
                </option>
            <?php endfor; ?>
        </select>

        <label>Year of Study</label>
        <select name="year_of_study" required>
            <option value="">Select Year of Study</option>
            <option value="1">Year 1</option>
            <option value="2">Year 2</option>
            <option value="3">Year 3</option>
            <option value="4">Year 4</option>
            <option value="5">Year 5</option>
            <option value="6">Year 6</option>
        </select>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>

    </form>

    <p>Already have an account?
        <a href="login.php">Login here</a>
    </p>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
```