<?php
require 'config.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'] ?? 'staff';

    if (!in_array($role, ['admin', 'staff'])) {
        $role = 'staff';
    }

    if (empty($username)) {
        $errors[] = "Username is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    if (empty($confirm_password)) {
        $errors[] = "Confirm Password is required.";
    }

    if (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    $check = $conn->query(
        "SELECT * FROM users 
         WHERE username='$username' 
         OR email='$email'"
    );

    if ($check->num_rows > 0) {
        $errors[] = "Username or email already exists.";
    }

    if (empty($errors)) {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users
                (username, email, password_hash, role)
                VALUES
                ('$username', '$email', '$hashedPassword', '$role')";

        if ($conn->query($sql)) {
            $success = "Registration successful!";
        } else {
            $errors[] = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background:darkslategray;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 320px;
        }

        .auth-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .auth-box label {
            font-size: 14px;
            display: block;
            margin-bottom: 5px;
        }

        .auth-box input {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .auth-box select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .auth-box button {
            width: 100%;
            padding: 10px;
            background: #8b5426;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        .auth-box button:hover {
            background: #1d4ed8;
        }

        .auth-box p {
            text-align: center;
            font-size: 14px;
            margin-top: 15px;
        }

        .error-msg {
            color: red;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .success-msg {
            color: green;
            font-size: 14px;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="auth-box">

        <h2>Register</h2>

        <?php
        foreach ($errors as $error) {
            echo "<p class='error-msg'>" . htmlspecialchars($error) . "</p>";
        }

        if (!empty($success)) {
            echo "<p class='success-msg'>" . htmlspecialchars($success) . "</p>";
        }
        ?>

        <form method="POST">

            <label>Username:</label>
            <input type="text" name="username">

            <label>Email:</label>
            <input type="email" name="email">

            <label>Password:</label>
            <input type="password" name="password">

            <label>Confirm Password:</label>
            <input type="password" name="confirm_password">

            <label>Role:</label>
            <select name="role">
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">Register</button>

        </form>

        <p>Already have an account? <a href="login.php">Login here</a></p>

    </div>

</body>
</html>