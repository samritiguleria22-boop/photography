<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db2";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
$login_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_name'] = $user['name'];
            header("Location: user_dashboard.php");
            exit;
        } else {
            $login_error = "Invalid email or password.";
        }
    } else {
        $login_error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0e0e0e;
            --form-bg: #1c1c1c;
            --text-color: #e0e0e0;
            --input-bg: #2d2d2d;
            --border-color: #555;
            --accent-color: #edc305;
            --accent-hover: #c7a600;
            --error-bg: #2f1c1c;
            --error-text: #ff6b6b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: italic;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #1a1a1a;
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
        }

        .navbar ul {
            list-style: none;
            display: flex;
            justify-content: center;
            margin: 0;
            padding: 0;
        }

        .navbar ul li {
            margin: 0 18px;
        }

        .navbar ul li a {
            color: white;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            transition: color 0.3s;
        }

        .navbar ul li a:hover {
            color: var(--accent-color);
        }

        h2 {
            text-align: center;
            margin-top: 100px;
            font-size: 32px;
        }

        form {
            background-color: var(--form-bg);
            max-width: 450px;
            margin: 40px auto;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
            animation: fadeIn 1s ease-in-out;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            background-color: var(--input-bg);
            color: var(--text-color);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            margin-bottom: 20px;
            transition: border 0.3s, box-shadow 0.3s;
        }

        input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 8px rgba(237, 195, 5, 0.4);
            outline: none;
        }

        button {
            background-color: var(--accent-color);
            color: #000;
            border: none;
            padding: 14px;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s;
        }

        button:hover {
            background-color: var(--accent-hover);
            transform: scale(1.03);
        }

        .error {
            background-color: var(--error-bg);
            color: var(--error-text);
            max-width: 450px;
            margin: 20px auto;
            padding: 14px 20px;
            border-left: 5px solid #ff4d4d;
            border-radius: 8px;
            font-size: 15px;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .register-link a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @media (max-width: 600px) {
            form {
                padding: 30px 20px;
                margin: 30px 16px;
            }

            .navbar ul li {
                margin: 0 10px;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <ul>
        <li><a href="Home.php">Home</a></li>
        <li><a href="Services.php">Services</a></li>
        <li><a href="Portfolio.php">Portfolio</a></li>
        <li><a href="About.php">About</a></li>
        <li><a href="Contact.php">Contact</a></li>
        <li><a href="Registration.php">Register</a></li>
        <li><a href="userlogin.php">User Login</a></li>
        <li><a href="Admin.php">Admin</a></li>
    </ul>
</div>

<h2>Login to Your Account</h2>

<?php if ($login_error): ?>
    <div class="error"><?= $login_error ?></div>
<?php endif; ?>

<form method="POST" action="">
    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>

    <button type="submit">Login</button>
</form>

<div class="register-link">
    Don't have an account? <a href="Registration.php">Register here</a>
</div>


</body>
</html>
