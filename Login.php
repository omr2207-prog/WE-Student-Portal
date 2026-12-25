<?php
session_start();
require_once('config.php');
require_once('nav.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST["username"] ?? '');
    $password = $_POST["password"] ?? '';

    if (!empty($username)) {
        if (strlen($username) >= 3 && strlen($username) <= 49) {
        } else {
            $errors[] = 'Username must be between 3 and 49 characters';
        }
    } else {
        $errors[] = 'Please enter your username';
    }

    if (!empty($password)) {
    } else {
        $errors[] = 'Please enter your Password';
    }

    if (empty($errors)) {

        try {

            $sql = "SELECT * FROM users WHERE username = :username";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':username' => $username,
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {


                if ($user['role'] === 'admin' || $user['role'] === 'student') {

                    session_regenerate_id(true);

                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['user_id'] = $user['id'];

                    if ($user['role'] === 'admin') {

                        header("Location: dashboard.php");
                        exit();
                    } elseif ($user['role'] === 'student') {

                        header("Location: student.php");
                        exit();
                    }
                } else {

                    $errors[] = 'Invalid user role';
                }
            } else {

                $errors[] = 'Invalid username or password!';
            }
        } catch (PDOException $e) {

            $errors[] = 'Database error. Please try again later.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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

            <h2>Login</h2>

            <?php foreach ($errors as $error): ?>
                <p style="color: red;">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endforeach; ?>

            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter username"
                value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required>

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter Password"
                required>

            <button type="submit">Submit</button>

        </form>

    </div>

</body>

</html>