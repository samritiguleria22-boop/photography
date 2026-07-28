<?php

$imageId = isset($_GET['image']) ? $_GET['image'] : 1;

$portfolio_images = [
    'portrait' => [
        1 => [
            'src' => 'https://altselection.com/wp-content/uploads/2023/11/5-standards-de-beaute-pour-les-idols-Kpop-et-leurs-consequences--scaled.webp',
            'alt' => 'Portrait Portfolio Image',
            'description' => 'This portrait captures the delicate balance between beauty standards and cultural expectations, showcasing the artistic expression of modern-day idols in the entertainment industry. The lighting enhances the subject’s ethereal presence, drawing focus to the subtle emotions conveyed through posture and gaze. This shoot delves into how societal pressures shape image and identity, particularly in the world of K-pop and modern fame. Every element—from makeup to attire—contributes to a visual narrative that bridges cultural critique and visual storytelling.'
        ],
        4 => [
            'src' => 'https://images.pexels.com/photos/18799127/pexels-photo-18799127/free-photo-of-man-in-coat-on-bridge.jpeg',
            'alt' => 'Portrait Portfolio Image',
            'description' => 'A moody portrait captured on a bridge, capturing the contrast of the man’s posture with the urban background. The shoot explores themes of isolation and introspection within an urban landscape. The choice of muted colors and overcast lighting intensifies the mood, allowing the subject to appear contemplative and strong. The bridge serves as both a literal and symbolic passage, suggesting transition or inner conflict. This composition highlights the quiet strength found in solitude.'
        ],
        8 => [
            'src' => 'https://images.squarespace-cdn.com/content/v1/5c7986e69b7d150e05613d46/1553729531436-JGT1GL9NK1W575OXS3IH/Seattle-Studio-family-sister-portraiture-black-and-white-fine-art-baby-newborn-photography-satya-curcio-photography056.jpg?format=1500w',
            'alt' => 'Portrait Portfolio Image',
            'description' => 'A fine art black-and-white portrait of a family, capturing the deep emotions between siblings in a simple yet profound setting. This portrait session emphasizes timeless connection through minimalism. Every detail—from the soft lighting to the careful composition—enhances the emotional weight of the image. Black and white tones eliminate distraction, allowing raw expression to shine. This image was taken to reflect familial bonds that are strong, enduring, and tender in nature.'
        ]
    ],
    'family' => [
        2 => [
            'src' => 'https://i0.wp.com/amritammu.com/wp-content/uploads/2020/04/Family-photoshoot-with-baby-sibling-photoshoot-newborn-baby-photoshoot-with-parents-family-portrait-photography-24.jpg?fit=1920%2C1318&ssl=1',
            'alt' => 'Family Portfolio Image',
            'description' => 'A heartwarming family photo capturing the love and connection between parents and their newborn, showcasing the precious moments shared by the family. The natural light adds a softness that accentuates the intimacy of the scene. The shoot’s focus was to highlight the new beginnings and quiet joys of parenthood, using neutral tones and gentle composition to preserve the authenticity of the family’s bond.'
        ],
        5 => [
            'src' => 'https://meredithmckee.com/wp-content/uploads/2022/11/1-Seattle-family-photographer.jpg',
            'alt' => 'Family Portfolio Image',
            'description' => 'A stunning family portrait with the backdrop of the beautiful Pacific Northwest, showing the close bond between family members. This shoot captures the serenity of nature intertwined with the warmth of family life. Every frame celebrates joy, togetherness, and laughter in a natural, unposed style.'
        ],
        10 => [
            'src' => 'https://png.pngtree.com/background/20230403/original/pngtree-portrait-of-an-old-couple-vector-picture-image_2268302.jpg',
            'alt' => 'Family Portfolio Image',
            'description' => 'A heartwarming image of an elderly couple, representing the beauty of love and companionship through the years. Their gentle expressions and comfortable closeness speak volumes about a life lived together. The shoot is a tribute to enduring commitment, full of tenderness and grace.'
        ],
        13 => [
            'src' => 'https://images.squarespace-cdn.com/content/v1/5b2f1ddc50a54f8f4f3a89b0/1658347212433-SBWQGCAN4VUQDNSTFYJM/Parekh-64.jpg?format=1500w',
            'alt' => 'Family Portfolio Image',
            'description' => 'A beautiful family portrait taken during a joyous occasion, displaying the love and happiness between family members. This shoot used vibrant lighting and natural smiles to document the spirit of unity and celebration. Each person’s presence added warmth to the final composition.'
        ]
    ],
    'commercial' => [
        3 => [
            'src' => 'https://www.mgfilmproductions.com/uploads/1/4/5/8/145812880/389783587_8.jpg',
            'alt' => 'Commercial Portfolio Image',
            'description' => 'This image portrays a commercial photoshoot, with emphasis on modern product marketing and showcasing the perfect lighting and styling. The clean background and balanced composition make it ideal for advertising. Each detail—from pose to product placement—is carefully curated to reflect contemporary brand aesthetics.'
        ],
        7 => [
            'src' => 'https://static.wixstatic.com/media/83940f_942b17acce8b4f94b08ce0dad830d7a3~mv2.jpg',
            'alt' => 'Commercial Portfolio Image',
            'description' => 'A fashion-focused commercial shot highlighting a model’s elegant pose with a professional lighting setup, perfect for advertising. The styling, makeup, and pose all contribute to a bold editorial aesthetic, ideal for magazine covers or brand campaigns.'
        ],
        9 => [
            'src' => 'https://images.pexels.com/photos/3845495/pexels-photo-3845495.jpeg?auto=compress&cs=tinysrgb&w=600',
            'alt' => 'Commercial Portfolio Image',
            'description' => 'An image from a commercial photoshoot, focusing on product placement with a modern and sleek aesthetic. This type of composition is ideal for online promotions, where clarity and visual appeal are critical.'
        ],
        11 => [
            'src' => 'https://images.unsplash.com/photo-1635796342460-368cf1927238?fm=jpg&q=60&w=3000',
            'alt' => 'Commercial Portfolio Image',
            'description' => 'A professional shot of a male model, capturing both personality and elegance, perfect for showcasing fashion and personal branding. With dramatic lighting and a striking pose, this image speaks directly to viewers through visual storytelling.'
        ],
        15 => [
            'src' => 'https://blog.mapleholistics.com/wp-content/uploads/2019/03/pantene-3-minute-miracle.jpg',
            'alt' => 'Commercial Portfolio Image',
            'description' => 'This commercial image showcases a product with great lighting and emphasis on its features for marketing purposes. The glossy finish and vibrant packaging are highlighted to captivate consumer interest.'
        ]
    ],
    'wedding' => [
        6 => [
            'src' => 'https://www.redveds.com/wp-content/uploads/2023/10/DSC06869-scaled-2-1-18-4.jpeg',
            'alt' => 'Wedding Portfolio Image',
            'description' => 'An intimate moment from a wedding photoshoot, showcasing the newlyweds in a serene and emotional moment. This shoot was designed to capture the raw joy and elegance of matrimony, with a focus on natural light and tender gestures.'
        ],
        12 => [
            'src' => 'https://kamatharjun.b-cdn.net/wp-content/uploads/2023/06/wedding-Haldi-Photoshoot-in-Hyderabad-234.jpg',
            'alt' => 'Wedding Portfolio Image',
            'description' => 'A vibrant moment from a traditional wedding Haldi ceremony, full of joy, color, and cultural significance. The burst of yellow hues, cheerful faces, and ceremonial energy make this shoot both joyful and memorable.'
        ],
        14 => [
            'src' => 'https://kamatharjun.b-cdn.net/wp-content/uploads/2024/04/Pre-wedding-photoshoot-Bangalore-36.jpg',
            'alt' => 'Wedding Portfolio Image',
            'description' => 'An emotional moment captured during a pre-wedding photoshoot, highlighting the excitement and anticipation of the couple before their big day. The serene outdoor setting adds to the warmth and charm.'
        ],
        16 => [
            'src' => 'https://cdn.pixabay.com/photo/2023/12/19/11/16/red-8457517_640.jpg',
            'alt' => 'Wedding Portfolio Image',
            'description' => 'A stunning wedding photograph showing the elegance of a bridal dress with the vibrant red color of the decorations, adding to the mood of the celebration. The color red—symbolic of love and festivity—is central to this radiant image.'
        ]
    ]
];

$current_image = null;
$category = null;

foreach ($portfolio_images as $type => $images) {
    if (array_key_exists($imageId, $images)) {
        $current_image = $images[$imageId];
        $category = $type;
        break;
    }
}

if (!$current_image) {
    $current_image = reset($portfolio_images['portrait']);
    $category = 'portrait';
}

$category_images = $portfolio_images[$category];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Detail</title>
    <style>
        body {
            font-family: Italic;
            margin: 0;
            padding: 0;
            background-color: #111;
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

        .image-detail {
            margin-top: 100px;
            text-align: left;
            padding: 20px;
        }

        .image-detail img {
            width: 100%;
            max-width: 600px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .description {
            font-size: 18px;
            line-height: 1.6;
        }

        .other-images {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .other-images img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s;
        }

        .other-images img:hover {
            transform: scale(1.1);
        }

        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .back-button:hover {
            background-color: #f39c12;
        }
    </style>
</head>
<body>

    <div class="header"></div>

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

    <div class="image-detail">
        <img src="<?php echo $current_image['src']; ?>" alt="<?php echo $current_image['alt']; ?>">
        <h2><?php echo $current_image['alt']; ?></h2>
        <p class="description"><?php echo $current_image['description']; ?></p>
    </div>

    <div style="text-align: left; padding-left: 20px;">
        <a href="Portfolio.php" class="back-button">← Back to Portfolio</a>
    </div>

    <div class="other-images">
        <?php foreach ($category_images as $id => $image): ?>
            <a href="portfolio-detail.php?image=<?php echo $id; ?>">
                <img src="<?php echo $image['src']; ?>" alt="<?php echo $image['alt']; ?>">
            </a>
        <?php endforeach; ?>
    </div>

</body>
</html>
