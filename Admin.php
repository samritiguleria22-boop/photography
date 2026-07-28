<?php
session_start(); 

$correctLoginId = "samriti@gmail.com"; 
$correctPassword = "123456"; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $loginId = $_POST['loginId'];
    $password = $_POST['password'];

    
    if ($loginId === $correctLoginId && $password === $correctPassword) {
        $_SESSION['admin_logged_in'] = true; 
        header('Location: adminpanel.php'); 
        exit;
    } else {
        $errorMessage = "Invalid login credentials. Please try again";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photography Studio Login</title>
    <style>
        body {
            font-family: Italic;
            background-color: rgb(54, 44, 44);
            color: white;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Navbar styles */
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

        
        .login-container {
            background-color: #1a1a1a;
            padding: 40px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 4px 20px rgba(124, 124, 124, 0.6);
            text-align: center;
        }

        .login-container h2 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .input-field {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #444;
            border-radius: 5px;
            background-color: #333;
            color: white;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: #f39c12;
            background-color: #444;
        }

        .login-button {
            width: 100%;
            padding: 12px;
            background-color: #f39c12;
            margin-left: 1%;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .login-button:hover {
            background-color: #e67e22;
        }

        .login-button:active {
            background-color: #d35400;
        }

        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: #bbb;
        }

        .footer a {
            color: #f39c12;
            text-decoration: none;
            font-weight: bold;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: #ff4444;
            margin-top: 10px;
            font-size: 14px;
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

   
    <div class="login-container">
        <h2>Photography Studio </h2>
        <form action="#" method="POST">
            <input type="email" class="input-field" placeholder="Email Address" name="loginId" required>
            <input type="password" class="input-field" placeholder="Password" name="password" required>
            <button type="submit" class="login-button">Login</button>
        </form>

        <?php if (isset($errorMessage)): ?>
            <div class="error-message"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
    </div>

</body>
</html>
