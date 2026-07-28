<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db = "db2";


$conn = new mysqli($host, $user, $pass, $db);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $conn->real_escape_string($_POST['name']);
    $email    = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $address  = $conn->real_escape_string($_POST['address']);
    $phone    = $conn->real_escape_string($_POST['phone']);

    $sql = "INSERT INTO users (name, email, password, address, phone)
            VALUES ('$name', '$email', '$password', '$address', '$phone')";

    if ($conn->query($sql) === TRUE) {
       
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='error'>Error: " . $conn->error . "</div>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        :root {
            --bg-color: #121212;
            --form-bg: #1e1e1e;
            --text-color: #e0e0e0;
            --input-bg: #2c2c2c;
            --border-color: #444;
            --accent-color:rgb(237, 195, 5);
            --accent-hover: #218838;
            --error-bg: #f8d7da;
            --success-bg: #d4edda;
        }

        body {
            font-family: italic;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }

        
        .navbar {
            background-color: #333;
            padding: 15px 20px;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 10;
        }

        .navbar ul {
            list-style-type: none;
            display: flex;
            justify-content: center;
        }

        .navbar ul li {
            margin: 0 15px;
        }

        .navbar ul li a {
            text-decoration: none;
            color: white;
            font-size: 18px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .navbar ul li a:hover {
            color: #f39c12;
        }
        h2 {
            text-align: center;
            margin-top: 40px;
            font-size: 28px;
        }

        form {
            background-color: var(--form-bg);
            max-width: 500px;
            margin: 30px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }

        label {
            font-weight: 500;
            margin-bottom: 6px;
            display: block;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea {
            background: var(--input-bg);
            color: var(--text-color);
            width: 100%;
            padding: 12px;
            margin-bottom: 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            transition: border 0.3s ease;
        }

        input:focus,
        textarea:focus {
            border-color: var(--accent-color);
            outline: none;
        }

        button {
            background: var(--accent-color);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s;
        }

        button:hover {
            background: var(--accent-hover);
            transform: scale(1.02);
        }

        .success, .error {
            max-width: 500px;
            margin: 20px auto;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        .success {
            background-color: var(--success-bg);
            color: #155724;
            border-left: 6px solidrgb(242, 165, 10);
        }

        .error {
            background-color: var(--error-bg);
            color: #721c24;
            border-left: 6px solid #dc3545;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #bbb;
        }

        .login-link a {
            color:rgb(77, 79, 33);
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }

        .login-link a:hover {
            color:rgb(225, 161, 0);
            text-decoration: underline;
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
<h2>User Registration</h2>

<form method="POST" action="">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <label>Address:</label>
    <textarea name="address" required></textarea>

    <label>Phone:</label>
    <input type="text" name="phone" required>

    <button type="submit">Register</button>
</form>

<div class="login-link">
    Already registered? <a href="userlogin.php">Login here</a>
</div>

</body>
</html>
