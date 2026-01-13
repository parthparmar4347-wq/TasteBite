<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

/* 🔐 Authorization check */
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userName = $_SESSION["user_name"];
$avatarLetter = strtoupper($userName[0]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Savory — Discover Recipes</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<style>
:root {
  --font-main: 'Inter', sans-serif;
  --color-black: #1a1a1a;
  --color-gray: #666;
  --color-light-gray: #f5f5f5;
  --radius-card: 20px;
}

* { margin:0; padding:0; box-sizing:border-box; }
body {
  font-family: var(--font-main);
  background:#fff;
  color:var(--color-black);
}
a { text-decoration:none; color:inherit; }

nav {
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:1.2rem 4rem;
  background:#fff;
  position:sticky;
  top:0;
  z-index:100;
  border-bottom:1px solid #eee;
}

.nav-left {
  display:flex;
  gap:2.5rem;
  align-items:center;
}
.logo {
  font-size:1.5rem;
  font-weight:700;
}
.nav-links {
  display:flex;
  gap:2rem;
}
.nav-links a {
  color:var(--color-gray);
  font-weight:500;
}

.nav-right {
  display:flex;
  align-items:center;
  gap:1.2rem;
}

.search-bar {
  background:var(--color-light-gray);
  padding:0.6rem 1rem;
  border-radius:8px;
  display:flex;
  align-items:center;
  gap:0.5rem;
}
.search-bar input {
  border:none;
  background:transparent;
  outline:none;
}

.navbar {
  display:flex;
  align-items:center;
  gap:14px;
}

/* Avatar */
.avatar {
  width:38px;
  height:38px;
  border-radius:50%;
  background:#1a1a1a;
  color:#fff;
  font-weight:700;
  display:flex;
  align-items:center;
  justify-content:center;
  cursor:pointer;
}

/* Logout */
.logout {
  font-size:0.9rem;
  font-weight:500;
  color:var(--color-gray);
}
.logout:hover {
  text-decoration:underline;
}

/* Hero */
.hero {
  padding:5rem 2rem;
  text-align:center;
  background:linear-gradient(120deg,#fff6d9,#fff,#e6e6ff);
}
.hero h1 {
  font-size:3.2rem;
  margin-bottom:1rem;
}
.highlight {
  background:linear-gradient(90deg,#ff7e5f,#feb47b);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}
.hero p {
  color:var(--color-gray);
  max-width:600px;
  margin:auto;
}

/* Categories */
.categories {
  padding:4rem;
}
.grid {
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
  gap:1.5rem;
}
.card {
  background:#f9f9f9;
  border-radius:var(--radius-card);
  padding:1.5rem;
  transition:transform .2s;
}
.card:hover {
  transform:translateY(-6px);
}
.card-icon {
  font-size:2rem;
}
.card-title {
  font-weight:700;
  margin-top:.5rem;
}
.card-count {
  color:var(--color-gray);
  font-size:.9rem;
}

@media(max-width:768px){
  nav{padding:1rem;flex-direction:column;gap:1rem;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
  <div class="nav-left">
    <div class="logo">savory</div>
    <div class="nav-links">
      <a href="#">Discover</a>
      <a href="#">Categories</a>
      <a href="#">Collections</a>
    </div>
  </div>

  <div class="nav-right">
    <div class="search-bar">
      <i class="ri-search-line"></i>
      <input type="text" placeholder="Search recipes...">
    </div>

    <div class="navbar">
        <div class="avatar" title="<?= htmlspecialchars($userName) ?>">
            <?= $avatarLetter ?>
        </div>
      <a href="r1.php" class="logout">Logout</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <h1>Discover recipes you'll <span class="highlight">love</span></h1>
  <p>Personalized recommendations based on your preferences and cooking skills.</p>
</section>

<!-- MAIN -->
<main style="padding:40px;text-align:center">
  <h2>Welcome, <?= htmlspecialchars($userName) ?> 👋</h2>
  <p>You are logged in and authorized.</p>
</main>

<!-- CATEGORIES -->
<section class="categories">
  <div class="grid">
    <div class="card"><div class="card-icon">🍝</div><div class="card-title">Italian</div><div class="card-count">324 recipes</div></div>
    <div class="card"><div class="card-icon">🍜</div><div class="card-title">Asian</div><div class="card-count">512 recipes</div></div>
    <div class="card"><div class="card-icon">🥗</div><div class="card-title">Healthy</div><div class="card-count">289 recipes</div></div>
    <div class="card"><div class="card-icon">🍰</div><div class="card-title">Desserts</div><div class="card-count">186 recipes</div></div>
    <div class="card"><div class="card-icon">🌮</div><div class="card-title">Mexican</div><div class="card-count">143 recipes</div></div>
    <div class="card"><div class="card-icon">⚡</div><div class="card-title">Quick</div><div class="card-count">267 recipes</div></div>
  </div>
</section>

</body>
</html>
