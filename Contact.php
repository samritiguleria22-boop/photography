<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-M0k+..." crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    body {
      font-family: italic;
      background-color: #1f1f1f;
      margin: 0;
      padding-top: 70px;
      color: #fff;
    }

    .navbar {
      background-color: #333;
      padding: 15px 20px;
      position: fixed;
      width: 100%;
      top: 0;
      left: 0;
      z-index: 100;
    }

    .navbar ul {
      list-style-type: none;
      display: flex;
      justify-content: center;
      padding: 0;
    }

    .navbar ul li {
      margin: 0 15px;
    }

    .navbar ul li a {
      text-decoration: none;
      color: white;
      font-size: 16px;
      text-transform: uppercase;
      font-weight: bold;
    }

    .navbar ul li a:hover {
      color: #f39c12;
    }

    .contact-container {
      background: #2c2c2c;
      padding: 50px 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
      max-width: 1000px;
      margin: 0 auto;
      text-align: center;
    }

    .contact-container h1 {
      font-size: 2.8rem;
      color: #f39c12;
      margin-bottom: 10px;
    }

    .subtitle {
      color: #ccc;
      font-size: 1.1rem;
      margin-bottom: 30px;
    }

    .contact-info {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      margin-bottom: 40px;
    }

    .info-block {
      flex: 1 1 250px;
      margin: 20px;
      padding: 20px;
      background-color: #3c3c3c;
      border-radius: 10px;
    }

    .info-block i {
      font-size: 28px;
      color: #f39c12;
      margin-bottom: 15px;
    }

    .info-title {
      font-weight: bold;
      font-size: 1.2rem;
      letter-spacing: 1px;
      margin-bottom: 8px;
    }

    .info-detail {
      color: #e0e0e0;
      font-size: 0.95rem;
    }

    .map-container {
      margin-top: 40px;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
    }

    .map-container iframe {
      width: 100%;
      height: 400px;
      border: none;
    }

    .home-button {
      display: inline-block;
      background-color: #f39c12;
      color: white;
      padding: 12px 25px;
      font-size: 16px;
      font-weight: bold;
      border-radius: 8px;
      text-decoration: none;
      transition: all 0.3s ease;
      margin-top: 35px;
    }

    .home-button:hover {
      background-color: #e67e22;
      transform: translateY(-3px);
    }

    .home-button:active {
      background-color: #d35400;
      transform: translateY(1px);
    }

    @media (max-width: 768px) {
      .contact-info {
        flex-direction: column;
        align-items: center;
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

  <div class="contact-container">
    <h1>Contact Us</h1>
    <p class="subtitle">We’re here to help you — feel free to reach out to us!</p>
    
    <div class="contact-info">
      <div class="info-block">
        <i class="fas fa-map-marker-alt"></i>
        <div class="info-title">ADDRESS</div>
        <div class="info-detail">27 13 LowHaven, Springfield, MUMBAI</div>
      </div>
      <div class="info-block">
        <i class="fas fa-phone"></i>
        <div class="info-title">PHONE</div>
        <div class="info-detail">+1 111-343-4343<br><strong>Support Team:</strong> +1 (555) 123-4567</div>
      </div>
      <div class="info-block">
        <i class="fas fa-envelope"></i>
        <div class="info-title">EMAIL</div>
        <div class="info-detail">businessFILM_WIZZ@gmail.com</div>
      </div>
    </div>

    <div class="map-container">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241317.1160986187!2d72.74109995!3d19.0821978!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b63b0f0a8c3d%3A0x8f0a8c3d0b0a8c3d!2sMumbai%2C%20Maharashtra%2C%20India!5e0!3m2!1sen!2sin!4v1610000000000!5m2!1sen!2sin" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

    <a href="Home.php" class="home-button">Back to Home</a>
  </div>

</body>
</html>
