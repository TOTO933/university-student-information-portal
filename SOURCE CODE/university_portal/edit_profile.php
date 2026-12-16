```php
<?php
session_start();
require 'db.php';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = "";

// Get student's current information
$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Process profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $message = "Invalid request. Please refresh the page and try again.";
    } else {

        $gender = $_POST['gender'] ?? '';
        $phone_number = trim($_POST['phone_number'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        $allowed_genders = ['Female', 'Male', 'Prefer not to say'];

        if (
            empty($gender) ||
            empty($phone_number) ||
            empty($email) ||
            empty($address)
        ) {
            $message = "Please fill in all fields.";

        } elseif (!in_array($gender, $allowed_genders, true)) {
            $message = "Please select a valid gender.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please enter a valid email address.";

        } else {

            try {
                $update = $conn->prepare(
                    "UPDATE students
                     SET gender = :gender,
                         phone_number = :phone_number,
                         email = :email,
                         address = :address
                     WHERE id = :id"
                );

                $update->execute([
                    ':gender' => $gender,
                    ':phone_number' => $phone_number,
                    ':email' => $email,
                    ':address' => $address,
                    ':id' => $student_id
                ]);

                $message = "Your profile has been updated successfully!";

                // Reload updated information
                $stmt->execute([':id' => $student_id]);
                $student = $stmt->fetch(PDO::FETCH_ASSOC);

            } catch (PDOException $e) {
                if ($e->getCode() == "23000") {
                    $message = "That email address is already in use.";
                } else {
                    $message = "Unable to update your profile.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h2>Edit My Profile</h2>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <label>Gender</label>
        <select name="gender" required>
            <option value="Female"
                <?php if ($student['gender'] == 'Female') echo 'selected'; ?>>
                Female
            </option>

            <option value="Male"
                <?php if ($student['gender'] == 'Male') echo 'selected'; ?>>
                Male
            </option>

            <option value="Prefer not to say"
                <?php if ($student['gender'] == 'Prefer not to say') echo 'selected'; ?>>
                Prefer not to say
            </option>
        </select>

        <label>Phone Number</label>
        <input type="tel" name="phone_number"
               value="<?php echo htmlspecialchars($student['phone_number'] ?? ''); ?>"
               required>

        <label>Email Address</label>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>"
               required>

        <label>Address</label>
        <textarea name="address" required><?php
            echo htmlspecialchars($student['address'] ?? '');
        ?></textarea>

        <button type="submit">Save Changes</button>

    </form>

    <p>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>

</div>

</body>
</html>
```