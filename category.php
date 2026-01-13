<?php
session_start();

/* 🔐 Security Check */
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userName = $_SESSION["user_name"];
$avatarLetter = strtoupper($userName[0]);

// Get the category from the URL (e.g., category.php?type=italian)
$type = isset($_GET['type']) ? strtolower($_GET['type']) : 'all';

// ---------------------------------------------------------
// 🟢 THE DATABASE: Recipes with Real YouTube Links
// ---------------------------------------------------------
$db = [
    'italian' => [
        'title' => 'Italian Cuisine',
        'desc' => 'Authentic pasta, pizzas, and rustic flavors.',
        'banner' => 'https://images.unsplash.com/photo-1498579150354-977475b7ea0b?auto=format&fit=crop&w=1200&q=80',
        'recipes' => [
            ['name' => 'Creamy Tuscan Chicken', 'time' => '30 min', 'cal' => '420', 'img' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/qkBToLMRknM?si=irctqLFwA5tjQtZZ'],
            ['name' => 'Classic Carbonara', 'time' => '20 min', 'cal' => '580', 'img' => 'https://images.unsplash.com/photo-1612874742237-6526221588e3?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/D_2DBLAt57c?si=2XKhGfyIcS2bNBCY'],
            ['name' => 'Homemade Lasagna', 'time' => '90 min', 'cal' => '750', 'img' => 'https://images.unsplash.com/photo-1573070640082-32bf80e3efe0?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 'yt' => 'https://youtu.be/ztQZJ6eyaFg?si=-GiokZGmiv74-fKg'],
            ['name' => 'Risotto alla Milanese', 'time' => '45 min', 'cal' => '410', 'img' => 'https://images.unsplash.com/photo-1476124369491-e7addf5db371?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/GW6jyEg1twc?si=Dpn30VS0s6RyCOgW']
        ]
    ],
    'asian' => [
        'title' => 'Asian Flavors',
        'desc' => 'Bold spices, stir-frys, and savory broths.',
        'banner' => 'https://images.unsplash.com/photo-1552590635-27c2c2128abf?auto=format&fit=crop&w=1200&q=80',
        'recipes' => [
            ['name' => 'Thai Basil Chicken', 'time' => '20 min', 'cal' => '380', 'img' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/W50UzWe7c8U?si=_pJS7dMl_c65_6_L'],
            ['name' => 'Beef and Broccoli', 'time' => '25 min', 'cal' => '450', 'img' => 'https://plus.unsplash.com/premium_photo-1664478238082-3df93e48c491?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 'yt' => 'https://youtu.be/8eITNSfct3Q?si=rSnorJ9o-5CodBpz'],
            ['name' => 'Classic Ramen', 'time' => '60 min', 'cal' => '500', 'img' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/aafmrrx7Bh4?si=sQeQAFefilvwZRW1'],
            ['name' => 'Chicken Dumplings', 'time' => '50 min', 'cal' => '320', 'img' => 'https://plus.unsplash.com/premium_photo-1661600643912-dc6dbb1db475?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 'yt' => 'https://youtu.be/WxXFeBP0Lb4?si=EpfJIhiZqxcP4nvG']
        ]
    ],
    'healthy' => [
        'title' => 'Healthy Eating',
        'desc' => 'Nutritious bowls, salads, and lean proteins.',
        'banner' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1200&q=80',
        'recipes' => [
            ['name' => 'Mediterranean Quinoa Bowl', 'time' => '20 min', 'cal' => '340', 'img' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/omE9t_2zbB0?si=Cju1BFLWu2CfMz0e'],
            ['name' => 'Grilled Salmon & Veggies', 'time' => '25 min', 'cal' => '440', 'img' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/4SCreGAC4Xo?si=auJ23B50rjXBQwDw'], // Generic placeholder logic if video missing, but trying real ones
            ['name' => 'Avocado Toast with Egg', 'time' => '10 min', 'cal' => '320', 'img' => 'https://plus.unsplash.com/premium_photo-1676106621595-74d78ff8b184?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 'yt' => 'https://youtu.be/7z96ide2-no?si=9359AC3HEMpgqOWx'],
            ['name' => 'Green Goddess Salad', 'time' => '15 min', 'cal' => '290', 'img' => 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/GIMOQPs3pwc?si=XtFUb4i2w_Bu-UXc']
        ]
    ],
    'desserts' => [
        'title' => 'Sweet Desserts',
        'desc' => 'Indulgent cakes, cookies, and pastries.',
        'banner' => 'https://images.unsplash.com/photo-1551024601-5637ade9b86d?auto=format&fit=crop&w=1200&q=80',
        'recipes' => [
            ['name' => 'Classic Tiramisu', 'time' => '45 min', 'cal' => '450', 'img' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/AIIifNiMFVw?si=h5-WhWaW7uPCoOfq'],
            ['name' => 'Chocolate Lava Cake', 'time' => '40 min', 'cal' => '520', 'img' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/0gS6qZYxik0?si=st9W8kAuahz4N4wK'],
            ['name' => 'New York Cheesecake', 'time' => '60 min', 'cal' => '600', 'img' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/tspdJ6hxqnc?si=LEhOqxi9WxB5K_Ys'],
            ['name' => 'Fudgy Brownies', 'time' => '35 min', 'cal' => '400', 'img' => 'https://plus.unsplash.com/premium_photo-1716152295684-21731e330e36?w=100&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8RnVkZ3klMjBCcm93bmllc3xlbnwwfHwwfHx8MA%3D%3D', 'yt' => 'https://youtu.be/2Hw2pkJvdY0?si=90FJzlGNkYbQMTdh']
        ]
    ],
    'mexican' => [
        'title' => 'Mexican Fiesta',
        'desc' => 'Tacos, burritos, and spicy salsas.',
        'banner' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=1200&q=80',
        'recipes' => [
            ['name' => 'Street Tacos', 'time' => '40 min', 'cal' => '350', 'img' => 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/JKy9TNh1xB4?si=L9cBidXkLcs9WFVK'],
            ['name' => 'Beef Birria', 'time' => '3 hr', 'cal' => '600', 'img' => 'https://images.unsplash.com/photo-1695088224651-162033438b3b?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 'yt' => 'https://youtu.be/qqKNH2HRbD4?si=J7EkjvOwVvk-ggHg'],
            ['name' => 'Guacamole & Chips', 'time' => '10 min', 'cal' => '250', 'img' => 'https://plus.unsplash.com/premium_photo-1679435363575-093a3d0a52f3?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 'yt' => 'https://youtu.be/5ch37EM9BV4?si=M7p42KGvZi1YPLBk'],
            ['name' => 'Chicken Enchiladas', 'time' => '50 min', 'cal' => '520', 'img' => 'https://images.unsplash.com/photo-1610192244261-3f33de3f55e4?q=80&w=776&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 'yt' => 'https://youtu.be/ublnZ9It0uc?si=0BjfWjB6yzv_3Hng']
        ]
    ],
    'quick' => [
        'title' => 'Quick & Easy',
        'desc' => 'Meals ready in under 20 minutes.',
        'banner' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=1200&q=80',
        'recipes' => [
            ['name' => 'Avocado Toast', 'time' => '10 min', 'cal' => '320', 'img' => 'https://plus.unsplash.com/premium_photo-1676106623583-e68dd66683e3?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 'yt' => 'https://youtu.be/7z96ide2-no?si=9359AC3HEMpgqOWx'],
            ['name' => 'Garlic Butter Noodles', 'time' => '15 min', 'cal' => '300', 'img' => 'https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/nE2p4OqYLKc?si=jSfk8Yd1bvpE1LEB'],
            ['name' => 'Caprese Salad', 'time' => '10 min', 'cal' => '250', 'img' => 'https://images.unsplash.com/photo-1592417817098-8fd3d9eb14a5?auto=format&fit=crop&w=600', 'yt' => 'https://youtu.be/gOcfUgd4ekA?si=wZE7EdLnjTu2i-q4'],
            ['name' => 'Egg Fried Rice', 'time' => '15 min', 'cal' => '350', 'img' => 'https://plus.unsplash.com/premium_photo-1694141252774-c937d97641da?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8RWdnJTIwRnJpZWQlMjBSaWNlfGVufDB8fDB8fHww', 'yt' => 'https://youtu.be/zZNhVv7fmSE?si=kzx_w4nxJhWyd8ub']
        ]
    ]
];

// Check if category exists, else show default
$currentCategory = array_key_exists($type, $db) ? $db[$type] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TasteBite — <?= $currentCategory ? htmlspecialchars($currentCategory['title']) : 'Categories' ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<style>
:root { --font-main: 'Inter', sans-serif; --color-black: #1a1a1a; --color-gray: #666; --color-light-gray: #f5f5f5; --radius-card: 20px; }
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: var(--font-main); background:#fff; color:var(--color-black); }
a { text-decoration:none; color:inherit; }

/* NAV (Simplified) */
nav { display:flex; justify-content:space-between; align-items:center; padding:1.2rem 4rem; background:#fff; border-bottom:1px solid #eee; position:sticky; top:0; z-index:100; }
.logo { font-size:1.5rem; font-weight:700; }
.back-btn { display:flex; align-items:center; gap:8px; font-weight:600; color:var(--color-gray); transition:0.2s; }
.back-btn:hover { color:var(--color-black); transform:translateX(-4px); }

/* HERO */
.cat-hero {
    height: 300px;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?= $currentCategory['banner'] ?>');
    background-size: cover; background-position: center;
    color: white; display: flex; flex-direction: column; justify-content: center; align-items: center;
    text-align: center;
}
.cat-hero h1 { font-size: 3rem; margin-bottom: 0.5rem; }
.cat-hero p { font-size: 1.1rem; opacity: 0.9; }

/* GRID */
.container { max-width: 1200px; margin: 0 auto; padding: 4rem 2rem; }
.recipe-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; }

/* CARD */
.recipe-card {
    border-radius: var(--radius-card); overflow: hidden; background: #fff;
    border: 1px solid #eee; transition: transform 0.2s, box-shadow 0.2s;
    display: flex; flex-direction: column;
}
.recipe-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }

.card-image { height: 200px; background-size: cover; background-position: center; position: relative; }
.play-overlay {
    position: absolute; inset: 0; background: rgba(0,0,0,0.2);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: 0.2s;
}
.recipe-card:hover .play-overlay { opacity: 1; }
.play-btn {
    width: 50px; height: 50px; background: white; border-radius: 50%;
    display: flex; align-items: center; justify-content: center; color: #cc0000; font-size: 1.5rem;
}

.card-details { padding: 1.2rem; flex-grow: 1; display: flex; flex-direction: column; }
.recipe-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem; }
.meta-row { margin-top: auto; display: flex; gap: 15px; font-size: 0.85rem; color: var(--color-gray); }

.yt-btn {
    display: block; width: 100%; text-align: center; background: #cc0000;
    color: white; padding: 10px; margin-top: 15px; border-radius: 8px; font-weight: 600;
}
.yt-btn:hover { background: #aa0000; }

.error-box { text-align: center; padding: 5rem; }
</style>
</head>
<body>

<nav>
    <a href="r2.php" class="back-btn"><i class="ri-arrow-left-line"></i> Back to Dashboard</a>
    <div class="logo">TasteBite</div>
    <div></div> </nav>

<?php if ($currentCategory): ?>
    <section class="cat-hero">
        <h1><?= htmlspecialchars($currentCategory['title']) ?></h1>
        <p><?= htmlspecialchars($currentCategory['desc']) ?></p>
    </section>

    <div class="container">
        <div class="recipe-grid">
            <?php foreach($currentCategory['recipes'] as $recipe): ?>
                <div class="recipe-card">
                    <div class="card-image" style="background-image: url('<?= $recipe['img'] ?>');">
                        <div class="play-overlay">
                            <div class="play-btn"><i class="ri-play-fill"></i></div>
                        </div>
                    </div>
                    <div class="card-details">
                        <div class="recipe-title"><?= htmlspecialchars($recipe['name']) ?></div>
                        <div class="meta-row">
                            <span><i class="ri-time-line"></i> <?= $recipe['time'] ?></span>
                            <span><i class="ri-fire-line"></i> <?= $recipe['cal'] ?> cal</span>
                        </div>
                        <a href="<?= $recipe['yt'] ?>" target="_blank" class="yt-btn">
                            <i class="ri-youtube-fill"></i> Watch Tutorial
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php else: ?>
    <div class="error-box">
        <h2>Category not found 😕</h2>
        <p>Please go back and select a valid category.</p>
        <br>
        <a href="r2.php" class="yt-btn" style="width:200px; margin:0 auto; background:#333;">Go Home</a>
    </div>
<?php endif; ?>

</body>
</html>