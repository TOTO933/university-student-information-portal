
<?php
?>
<!DOCTYPE html>
<html>
<head>
    <title>UniPortal - University Student Information System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>UNIPORTAL</h1>
    <p>University Student Information Management System</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="#about">About</a>
    <a href="register.php">Student Registration</a>
</nav>

<main class="dashboard-container">

    <section style="text-align:center; padding:30px 10px;">
        <h1>Welcome to the University Portal</h1>
        <p>Choose your account type to continue.</p>
    </section>

    <div style="display:flex; gap:25px; flex-wrap:wrap; justify-content:center;">

        <div class="form-container" style="flex:1; min-width:260px; text-align:center;">
            <h2>Student Portal</h2>

            <p>Access your student account and academic information.</p>

            <a href="login.php">
                <button type="button">Student Login</button>
            </a>

            <p>
                New student?
                <a href="register.php">Register here</a>
            </p>
        </div>

        <div class="form-container" style="flex:1; min-width:260px; text-align:center;">
            <h2>Admin Portal</h2>

            <p>Manage student records and portal information.</p>

            <a href="admin_login.php">
                <button type="button">Admin Login</button>
            </a>
        </div>

    </div>

    <section id="about" style="text-align:center; padding:35px 10px;">
        <h2>About UniPortal</h2>

        <p>
            UniPortal is a university information management system
            designed to support student registration, academic
            information management and administrative activities.
        </p>
    </section>

</main>

<footer style="text-align:center; padding:20px;">
    <p>&copy; 2026 University Student Information Management System.</p>
</footer>

</body>
</html>
