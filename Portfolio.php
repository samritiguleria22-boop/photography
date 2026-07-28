<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio</title>
  <style>
    body {
      font-family: italic;
      margin: 0;
      padding: 0;
      background-color: rgb(54, 44, 44);
      color: #fff;
      text-align: center;
    }

    .header {
      background: linear-gradient(to right, #000, #222);
      padding: 20px;
      font-size: 25px;
      text-align: left;
      font-weight: bold;
      padding-left: 30px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.6);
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
      margin: 0;
      padding: 0;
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

    .portfolio-title {
      font-size: 36px;
      font-weight: bold;
      letter-spacing: 3px;
      margin-top: 100px;
      text-transform: uppercase;
      color: #f39c12;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
    }

    .category-filters {
      margin-top: 30px;
    }

    .category-filters button {
      background-color: #333;
      color: white;
      padding: 10px 20px;
      font-size: 18px;
      margin: 0 10px;
      border: none;
      cursor: pointer;
      text-transform: uppercase;
    }

    .category-filters button:hover {
      background-color: #f39c12;
    }

    .image-container {
      width: 85%;
      margin: auto;
      margin-top: 40px;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 25px;
      justify-items: center;
      min-height: 300px;
    }

    .image-container a {
      display: block;
      overflow: hidden;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
      transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
      background-color: #fff;
      border: 1px solid #ddd;
      width: 100%;
      height: 300px;
    }

    .image-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 15px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .image-container img:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
      filter: brightness(1.2);
    }

    .back-button-container {
      margin-top: 30px;
      display: none;
    }

    .back-button-container button {
      background-color: #f39c12;
      color: white;
      font-size: 20px;
      padding: 12px 30px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .back-button-container button:hover {
      background-color: #e67e22;
    }

    .empty-message {
      display: none;
      color: #ccc;
      font-size: 20px;
      margin-top: 20px;
    }

    @media (max-width: 768px) {
      .portfolio-title {
        font-size: 28px;
      }

      .image-container {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      }
    }

    @media (max-width: 480px) {
      .navbar ul li {
        margin: 0 10px;
      }

      .portfolio-title {
        font-size: 24px;
      }

      .image-container {
        grid-template-columns: 1fr 1fr;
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

  <div class="portfolio-title">Portfolio</div>

  <div class="category-filters">
    <button onclick="filterCategory('portrait')">Portrait</button>
    <button onclick="filterCategory('family')">Family</button>
    <button onclick="filterCategory('wedding')">Wedding</button>
    <button onclick="filterCategory('commercial')">Commercial</button>
  </div>

  <div class="back-button-container" id="backBtnContainer">
    <button onclick="filterCategory('all')">Back to Portfolio</button>
  </div>

  <div class="image-container" id="imageContainer">
    <!-- Portrait -->
    <a href="portfolio-detail.php?image=1" class="portrait"><img src="https://altselection.com/wp-content/uploads/2023/11/5-standards-de-beaute-pour-les-idols-Kpop-et-leurs-consequences--scaled.webp" alt="Portrait Portfolio Image"></a>
    <a href="portfolio-detail.php?image=4" class="portrait"><img src="https://images.pexels.com/photos/18799127/pexels-photo-18799127/free-photo-of-man-in-coat-on-bridge.jpeg" alt="Portrait Portfolio Image"></a>
    <a href="portfolio-detail.php?image=8" class="portrait"><img src="https://images.squarespace-cdn.com/content/v1/5c7986e69b7d150e05613d46/1553729531436-JGT1GL9NK1W575OXS3IH/Seattle-Studio-family-sister-portraiture-black-and-white-fine-art-baby-newborn-photography-satya-curcio-photography056.jpg?format=1500w" alt="Portrait Portfolio Image"></a>

    <!-- Family -->
    <a href="portfolio-detail.php?image=2" class="family"><img src="https://i0.wp.com/amritammu.com/wp-content/uploads/2020/04/Family-photoshoot-with-baby-sibling-photoshoot-newborn-baby-photoshoot-with-parents-family-portrait-photography-24.jpg?fit=1920%2C1318&ssl=1" alt="Family Portfolio Image"></a>
    <a href="portfolio-detail.php?image=5" class="family"><img src="https://meredithmckee.com/wp-content/uploads/2022/11/1-Seattle-family-photographer.jpg" alt="Family Portfolio Image"></a>
    <a href="portfolio-detail.php?image=13" class="family"><img src="https://images.squarespace-cdn.com/content/v1/5b2f1ddc50a54f8f4f3a89b0/1658347212433-SBWQGCAN4VUQDNSTFYJM/Parekh-64.jpg?format=1500w" alt="Family Portfolio Image"></a>

    <!-- Wedding -->
    <a href="portfolio-detail.php?image=6" class="wedding"><img src="https://www.redveds.com/wp-content/uploads/2023/10/DSC06869-scaled-2-1-18-4.jpeg" alt="Wedding Portfolio Image"></a>
    <a href="portfolio-detail.php?image=12" class="wedding"><img src="https://kamatharjun.b-cdn.net/wp-content/uploads/2023/06/wedding-Haldi-Photoshoot-in-Hyderabad-234.jpg" alt="Wedding Portfolio Image"></a>
    <a href="portfolio-detail.php?image=14" class="wedding"><img src="https://kamatharjun.b-cdn.net/wp-content/uploads/2024/04/Pre-wedding-photoshoot-Bangalore-36.jpg" alt="Wedding Portfolio Image"></a>

    <!-- Commercial -->
    <a href="portfolio-detail.php?image=3" class="commercial"><img src="https://www.mgfilmproductions.com/uploads/1/4/5/8/145812880/389783587_8.jpg" alt="Commercial Portfolio Image"></a>
    <a href="portfolio-detail.php?image=7" class="commercial"><img src="https://static.wixstatic.com/media/83940f_942b17acce8b4f94b08ce0dad830d7a3~mv2.jpg" alt="Commercial Portfolio Image"></a>
    <a href="portfolio-detail.php?image=9" class="commercial"><img src="https://images.pexels.com/photos/3845495/pexels-photo-3845495.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Commercial Portfolio Image"></a>
  </div>

  <div class="empty-message" id="emptyMessage">No images available for this category.</div>

  <script>
    function filterCategory(category) {
      const allImages = document.querySelectorAll('.image-container a');
      const backBtn = document.getElementById('backBtnContainer');
      const emptyMessage = document.getElementById('emptyMessage');
      let count = 0;

      allImages.forEach(image => {
        if (image.classList.contains(category) || category === 'all') {
          image.style.display = 'block';
          count++;
        } else {
          image.style.display = 'none';
        }
      });

      if (category !== 'all') {
        backBtn.style.display = 'block';
      } else {
        backBtn.style.display = 'none';
      }

      emptyMessage.style.display = count === 0 ? 'block' : 'none';
    }

    // Show all on load
    filterCategory('all');
  </script>

</body>
</html>
