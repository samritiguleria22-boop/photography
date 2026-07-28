<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photography Studio</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        
        body {
            font-family: italic;
            margin: 0;
            padding: 0;
            background-color: #333;
            color: white;
            box-sizing: border-box;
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

        .container {
            display: flex;
            height: 100vh;
            padding-top: 80px;
        }

        
        .left {
            width: 50%;
            background-color: rgba(196, 193, 193, 0.8);
            color: black;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            border-radius: 10px;
            margin-left: 20px;
        }

        .text-box {
            text-align: left;
        }

        .text-box h1 {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #f39c12;
        }

        .text-box h2 {
            font-size: 40px;
            font-weight: 600;
            margin-bottom: 20px;
            color: white;
        }

        .book-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #f39c12;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .book-btn:hover {
            background-color: #e67e22;
            transform: scale(1.05);
        }

      
        .right {
            width: 50%;
            background: url('https://theprettypic.com/wp-content/uploads/2024/03/people-black-and-white-photo-caption.webp') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-radius: 10px;
        }

        .right::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); 
            border-radius: 10px;
        }
       
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                height: auto;
                padding-top: 60px;
            }

            .left, .right {
                width: 100%;
                padding: 20px;
            }

            .text-box h2 {
                font-size: 30px;
            }

            .book-btn {
                width: 100%;
                padding: 12px;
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

    
    <div class="container">
      
        <div class="left">
            <div class="text-box">
                <h1>FILM_WIZZ</h1>
                <h2>PHOTOGRAPHY STUDIO</h2>
                <a href="javascript:void(0);" class="book-btn" onclick="checkRegistration()">Book Now</a>
            </div>
        </div>

    
    <div class="right">
  
</div>

        </div>
    </div>

   
    <script>
   
    function checkRegistration() {
        var isRegistered = true; 

        if (!isRegistered) {
            alert('Please register first!');
            window.location.href = "Registration.php";
        } else {
            window.location.href = "Services.php";
        }
    }
</script>

    </script>

</body>
</html>
