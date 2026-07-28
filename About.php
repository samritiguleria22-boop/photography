<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <style>
        body {
            font-family: Italic;
            margin: 0;
            padding: 0;
            background-color:rgb(54, 44, 44);
            color: white;
            text-align: center;
        }
        .header {
            background: linear-gradient(to right, #000, #222);
            padding: 20px;
            font-size: 20px;
            text-align: left;
            font-weight: bold;
            padding-left: 30px;
        }
        body {
            font-family: Italic;
            background-color: #111;
            color: white;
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
            margin-top: 100px; 
        }

        .about-title {
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #f39c12;
            margin-top: 50px;
        }

        .about-container {
            display: flex;
            width: 80%;
            margin: auto;
            margin-top: 40px;
            align-items: center;
            text-align: left;
        }
        .about-text {
            width: 50%;
            padding: 20px;
            background: white;
            color: black;
        }
        .about-text h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .about-text p {
            font-size: 16px;
            line-height: 1.5;
        }
        .about-image {
            width: 50%;
        }
        .about-image img {
            width: 100%;
            height: auto;
            border-radius: 5px;
        }

        .about-container2 {
            display: flex;
            width: 80%;
            margin: auto;
            margin-top: 40px;
            align-items: center;
            text-align: right;
        }
        .about-text2 {
            width: 50%;
            padding: 20px;
            background: white;
            color: black;
        }
        .about-text2 h3 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .about-text2 p {
            font-size: 16px;
            line-height: 1.5;
        }
        .about-image2 {
            width: 50%;
        }
        .about-image2 img {
            width: 100%;
            height: auto;
            border-radius: 5px;
        }

       
        .behind-scenes {
            margin-top: 50px;
            padding: 40px;
            background-color: #222;
        }

        .behind-scenes h2 {
            font-size: 28px;
            margin-bottom: 20px;
        }

        .behind-scenes-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .behind-scenes-image {
            width: 30%;
        }

        .behind-scenes-image img {
            width: 100%;
            height: auto;
            border-radius: 5px;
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
        <div class="about-title">ABOUT</div>

       
        <div class="about-container">
            <div class="about-text">
                <h2>Meet the Photographer</h2>
                <p>
                    Hi, I’m Samriti, a passionate photographer with over 1 years of experience in capturing life's most beautiful moments. 
                    My focus is on creating timeless, high-quality images that tell a story and evoke emotions.
                </p>
                <p>
                    Whether it's a wedding, a portrait session, or a commercial shoot, I strive to provide my clients with photographs that they’ll cherish forever. 
                    My love for photography drives me to continuously improve and evolve my skills.
                </p>
            </div>
            <div class="about-image">
                <img src="samriti.jpg" alt="Photographer Samriti">
            </div>
        </div>


        
        <div class="behind-scenes">
            <h2>Behind the Scenes</h2>
            <div class="behind-scenes-container">
                <div class="behind-scenes-image">
                    <img src="lights.jpg" alt="Behind the Scene 1">
                </div>
                <div class="behind-scenes-image">
                    <img src="family.jpg" alt="Behind the Scene 2">
                </div>
                <div class="behind-scenes-image">
                    <img src="wedding.jpg" alt="Behind the Scene 3">
                </div>
            </div>
        </div>

    </div>

</body>
</html>
