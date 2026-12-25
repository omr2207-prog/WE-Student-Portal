<?php
require_once('nav.php');
require_once('auth_check.php');

if ($_SESSION['role'] !== 'student') {
    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h1 class="text-center text-success">
            Student Dashboard
        </h1>

        <p class="text-center">
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
        </p>

        <div class="alert alert-info text-center">
            You are logged in as a Student.
        </div>

        <div class="text-center">
            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>
        </div>

    </div>

</body>

</html>