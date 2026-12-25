<?php
require_once('config.php');
require_once('nav.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST["name"] ?? '');
    $password = $_POST["password"] ?? '';
    $role = $_POST["role"] ?? '';

    if (!empty($name)) {
        if (strlen($name) >= 3 && strlen($name) <= 49) {
        } else {
            $errors[] = 'Name must be between 3 and 49 characters';
        }
    } else {
        $errors[] = 'Please enter your name';
    }

    if (!empty($password)) {
        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        }
    } else {
        $errors[] = 'Please enter your Password';
    }

    // Role Validation
    if ($role !== '') {
        if ($role !== 'student' && $role !== 'admin') {
            $errors[] = 'Please select a valid role';
        }
    } else {
        $errors[] = 'Please enter your role';
    }

    if (empty($errors)) {

        try {


            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(username, password, role)
                    VALUES(:name, :password, :role)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':name' => $name,
                ':password' => $hashedPassword,
                ':role' => $role,
            ]);

            echo "Student Added Successfully!";
        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {
                $errors[] = 'Username already exists!';
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <style>
        body {
            margin: 5px;
            padding: 5px;
            font-size: medium;
            font-family: cursive;
            color: lightcoral;
            background: linear-gradient(135deg, #0f172a, #ffffff);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        form {
            margin: 8%;
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .student-form {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.3);
        }

        .student-form h2 {
            text-align: center;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .student-form p {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        .student-form label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: bold;
        }

        .student-form input,
        .student-form select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }

        .student-form input:focus,
        .student-form select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 5px rgba(37, 99, 235, 0.3);
        }

        .student-form button {
            width: 100%;
            padding: 13px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .student-form button:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
        }
    </style>

    <div class="continar">

        <form class="student-form" method="POST">

            <h2>Student Registration</h2>
            <p>Enter student information below</p>

            <?php foreach ($errors as $error): ?>
                <p style="color: red;">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endforeach; ?>

            <label for="name">Name</label>
            <input type="text" id="name" name="name"
                placeholder="Enter Name"
                value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                placeholder="Enter password">

            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">Submit</button>

        </form>

    </div>

</body>


</html>