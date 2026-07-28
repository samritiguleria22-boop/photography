<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet"> <!-- Google Font -->
    <style>
        body {
            font-family: Italic;
            margin: 0;
            padding: 0;
            background-color: #222222;
            color: white;
            text-align: center;
            overflow-x: hidden; 
            overflow-y: scroll; 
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

        .content {
            margin-top: 120px; 
            padding: 20px;
        }

        .services-title {
            font-size: 40px;
            font-weight: 600;
            color: #f39c12;
            letter-spacing: 2px;
            margin-top: 50px;
            margin-bottom: 30px;
        }

        .service-container {
            display: flex;
            flex-direction: column; 
            justify-content: flex-start;
            gap: 50px;
            margin-bottom: 50px;
            padding-bottom: 20px;
        }

        .service-box {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            width: 80%; 
            height: 600px; 
            transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
            margin: 0 auto; 
            margin-bottom: 30px; 
            background-color: rgba(0, 0, 0, 0.3);
        }

        .service-box:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background-color: rgba(0, 0, 0, 0.4); 
        }

        .service-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease, opacity 0.3s ease;
            border-radius: 15px;
        }

        .service-box:hover img {
            transform: scale(1.1);
            opacity: 0.9;
        }

        .service-text {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(255, 255, 255, 0.5); 
            color: black;
            padding: 20px;
            width: 80%;
            text-align: center;
            border-radius: 10px;
            transition: background-color 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .service-box:hover .service-text {
            background-color: rgba(255, 255, 255, 0.7); 
        }

        .service-text h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .service-text p {
            margin: 10px 0;
            font-size: 16px;
        }

        .service-text button {
            background-color: #f39c12;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 16px;
            color: white;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .service-text button:hover {
            background-color: #e67e22;
        }

        .service-text button a {
            color: white;
            text-decoration: none;
        }

        .service-text button a:hover {
            color: black;
        }

        html {
            scroll-behavior: smooth;
        }

        @media (min-width: 768px) {
            .service-container {
                display: flex;
                flex-wrap: wrap; 
                justify-content: center;
                gap: 20px;
            }

            .service-box {
                width: 45%; 
                height: 600px; 
            }
        }

        @media (min-width: 1200px) {
            .service-box {
                width: 60%;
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

    <div class="content">
        <div class="services-title">OUR SERVICES</div>

        <div class="service-container">
            <div class="service-box">
                <img src="https://images.pexels.com/photos/4049467/pexels-photo-4049467.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Portraits">
                <div class="service-text">
                    <h2>Portraits</h2>
                    <p>Duration: 2 hours</p>
                    <p>Price: 18,000 (Base Price for 2 hours)</p>
                    <p>Additional Hour: 7,000</p>
                    <button><a href="book.php">Book Now</a></button>
                </div>
            </div>

            <div class="service-box">
                <img src="https://images.pexels.com/photos/3995921/pexels-photo-3995921.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Family">
                <div class="service-text">
                    <h2>Family</h2>
                    <p>Duration: 3 hours</p>
                    <p>Price: 22,500 (Base Price for 3 hours)</p>
                    <p>Additional Hour: 7,500</p>
                    <button><a href="book2.php">Book Now</a></button>
                </div>
            </div>

            <div class="service-box">
                <img src="https://images.prismic.io/milanmagic/e687a9ef-16b6-4066-a091-85cea37af045_4+the+love+proposal+pose.jpg?auto=compress,format&rect=0,0,1080,1349&w=740&h=924" alt="Wedding">
                <div class="service-text">
                    <h2>Wedding</h2>
                    <p>Duration: 2 hours</p>
                    <p>Price: 28,000 (Base Price for 2 hours)</p>
                    <p>Additional Hour: 10,000</p>
                    <button><a href="book3.php">Book Now</a></button>
                </div>
            </div>

            <div class="service-box">
                <img src="https://images.pexels.com/photos/14097804/pexels-photo-14097804.jpeg" alt="Commercial">
                <div class="service-text">
                    <h2>Commercial</h2>
                    <p>Duration: 4 hours</p>
                    <p>Price: 20,000 (Base Price for 4 hours)</p>
                    <p>Additional Hour: 5,000</p>
                    <button><a href="book4.php">Book Now</a></button>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
