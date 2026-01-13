<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

/* 🔐 Authorization check */
if (!isset($_SESSION["user_id"])) {
    $userName = "Guest";
} else {
    $userName = $_SESSION["user_name"];
}

$avatarLetter = strtoupper($userName[0]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TasteBite — Discover Recipes</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<style>
:root {
  --font-main: 'Inter', sans-serif;
  --color-black: #1a1a1a;
  --color-gray: #666;
  --color-light-gray: #f5f5f5;
  --radius-card: 20px;
  --gradient-primary: linear-gradient(90deg, #ff7e5f, #feb47b);
}

* { margin:0; padding:0; box-sizing:border-box; }
body {
  font-family: var(--font-main);
  background:#fff;
  color:var(--color-black);
  animation: fadeInPage 1s ease-out forwards;
  opacity: 0;
}
@keyframes fadeInPage {
    0% { opacity: 0; filter: blur(5px); }
    100% { opacity: 1; filter: blur(0); }
}
body.modal-open { overflow: hidden; }

a { text-decoration:none; color:inherit; }

/* --- NAV --- */
nav {
  display:flex; justify-content:space-between; align-items:center;
  padding:1.2rem 4rem; background:#fff; position:sticky; top:0; z-index:100;
  border-bottom:1px solid #eee;
}
.nav-left { display:flex; gap:3rem; align-items:center; }
.logo { font-size:1.6rem; font-weight:800; letter-spacing:-0.5px; }

.nav-links { display:flex; gap:2.5rem; position: relative; }
.nav-item { 
    position: relative; padding: 0.5rem 0; cursor: pointer; 
    font-weight: 500; color: var(--color-gray); transition: 0.3s; 
}
.nav-item:hover { color: var(--color-black); }
.nav-item.active { color: var(--color-black); font-weight: 600; }
.nav-item.active::after {
  content: ''; position: absolute; bottom: -2px; left: 0; width: 100%; height: 3px;
  background: var(--gradient-primary); border-radius: 10px;
}

/* --- MEGA MENU --- */
.mega-menu {
  position: absolute; top: 100%; left: -50px; width: 600px;
  background: #fff; border-radius: 16px; padding: 20px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.1); border: 1px solid #eee;
  display: grid; grid-template-columns: 1fr 1fr; gap: 15px;
  opacity: 0; visibility: hidden; transform: translateY(10px);
  transition: all 0.3s ease; z-index: 200;
}
.nav-item:hover .mega-menu { opacity: 1; visibility: visible; transform: translateY(15px); }
.mega-item { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 10px; transition: 0.2s; }
.mega-item:hover { background: #f9f9f9; }
.mega-icon { font-size: 1.5rem; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 8px; }

/* Mega Menu Colors */
.bg-italian { background: #FFF3E0; color: #FF9800; }
.bg-asian { background: #E3F2FD; color: #2196F3; }
.bg-healthy { background: #E8F5E9; color: #4CAF50; }
.bg-dessert { background: #FCE4EC; color: #E91E63; }
.bg-mexican { background: #FFF8E1; color: #FFC107; }
.bg-quick { background: #ECEFF1; color: #607D8B; }
.mega-text h4 { font-size: 0.95rem; font-weight: 600; margin-bottom: 2px; }
.mega-text p { font-size: 0.8rem; color: #888; }

.nav-right { display:flex; align-items:center; gap:1.2rem; }
.search-bar {
  background:var(--color-light-gray); padding:0.6rem 1rem; border-radius:50px;
  display:flex; align-items:center; gap:0.5rem; transition: 0.3s;
}
.search-bar:focus-within { background: #fff; box-shadow: 0 0 0 2px #eee; width: 240px; }
.search-bar input { border:none; background:transparent; outline:none; font-family:inherit; width:100%; }

.navbar { display:flex; align-items:center; gap:14px; }
.avatar {
  width:40px; height:40px; border-radius:50%; background:#1a1a1a; color:#fff;
  font-weight:700; display:flex; align-items:center; justify-content:center; cursor:pointer;
}
.logout { font-size:0.9rem; font-weight:500; color:var(--color-gray); }
.logout:hover { text-decoration:underline; }

/* --- HERO --- */
.hero {
  padding:5rem 2rem; text-align:center;
  background:linear-gradient(120deg,#fff6d9,#fff,#e6e6ff);
}
.hero h1 { font-size:3.5rem; margin-bottom:1rem; letter-spacing: -1.5px; }
.highlight {
  background:linear-gradient(90deg,#ff7e5f,#feb47b);
  -webkit-background-clip:text; -webkit-text-fill-color:transparent;
}
.hero p { color:var(--color-gray); max-width:600px; margin:auto; line-height: 1.6; font-size: 1.1rem; }

/* --- COLLECTIONS --- */
.collections-section { padding: 2rem 4rem; overflow: hidden; }
.section-head-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
.section-title { font-size: 1.8rem; font-weight: 700; }
.scroll-container {
  display: flex; gap: 1.5rem; overflow-x: auto; padding-bottom: 20px;
  scrollbar-width: none; 
}
.scroll-container::-webkit-scrollbar { display: none; }

.collection-card {
  min-width: 280px; height: 320px; border-radius: 24px; position: relative; overflow: hidden;
  cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;
  box-shadow: 0 10px 20px rgba(0,0,0,0.1); border: 2px solid transparent;
}
.collection-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
.collection-card.active-collection { border-color: #ff7e5f; box-shadow: 0 0 0 4px rgba(255, 126, 95, 0.2); }

.collection-bg { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
.collection-card:hover .collection-bg { transform: scale(1.1); }
.collection-overlay {
  position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
  display: flex; flex-direction: column; justify-content: flex-end; padding: 20px; color: white;
}
.coll-badge { background: rgba(255,255,255,0.2); backdrop-filter: blur(5px); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; display: inline-block; width: fit-content; margin-bottom: 8px;}
.coll-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 5px; }
.coll-desc { font-size: 0.9rem; opacity: 0.8; }

/* --- CATEGORIES --- */
.categories { padding: 2rem 4rem; }
.grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:1.5rem; }
.card {
  border-radius:var(--radius-card); padding:1.5rem; transition:transform .2s, box-shadow .2s;
  cursor: pointer; position: relative; overflow: hidden; color: #1a1a1a; display: block;
}
.card:hover { transform:translateY(-6px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
.card-icon { font-size:2rem; margin-bottom: 0.5rem; }
.card-title { font-weight:700; font-size: 1.1rem; }
.card-count { font-size:.85rem; opacity: 0.7; font-weight: 500; margin-top: 4px; }

.card:nth-child(1) { background: linear-gradient(135deg, #FFEFBA 0%, #FFFFFF 100%); }
.card:nth-child(2) { background: linear-gradient(135deg, #E0C3FC 0%, #8EC5FC 100%); }
.card:nth-child(3) { background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%); }
.card:nth-child(4) { background: linear-gradient(135deg, #fad0c4 0%, #ffd1ff 100%); }
.card:nth-child(5) { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); }
.card:nth-child(6) { background: linear-gradient(135deg, #cfd9df 0%, #e2ebf0 100%); }

/* --- RECOMMENDED / GRID --- */
.recommended { padding: 0 4rem 4rem 4rem; min-height: 600px; }
.section-header { margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end; }
.section-subtitle { color: var(--color-gray); margin-top: 5px; }
.sort-select {
  padding: 8px 16px; border-radius: 20px; border: 1px solid #ddd;
  font-family: inherit; font-size: 0.9rem; color: #333; cursor: pointer;
  background: #fff; outline: none; transition: 0.2s;
}
.sort-select:hover { border-color: #000; }

.recipe-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 2rem; }
.recipe-card {
  border-radius: var(--radius-card); overflow: hidden; background: #fff;
  border: 1px solid #eee; transition: transform 0.2s, box-shadow 0.2s;
  cursor: pointer; position: relative; animation: fadeUp 0.5s ease forwards;
}
@keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

.recipe-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
.card-image {
  height: 200px; background-color: #eee; background-size: cover; background-position: center;
  position: relative;
}
.tag {
  position: absolute; bottom: 12px; left: 12px; background: #fff;
  padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.heart-btn {
  position: absolute; top: 12px; right: 12px; background: #fff;
  width: 32px; height: 32px; border-radius: 50%; display: flex;
  align-items: center; justify-content: center; transition: 0.2s;
}
.heart-btn:hover { transform: scale(1.1); }
.heart-btn.liked { color: #e74c3c; fill: #e74c3c; }

.card-details { padding: 1.2rem; }
.recipe-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem; }
.recipe-desc {
  font-size: 0.9rem; color: var(--color-gray); line-height: 1.5; margin-bottom: 1rem;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.meta-row { display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: var(--color-gray); }
.meta-left { display: flex; gap: 12px; }
.meta-item { display: flex; align-items: center; gap: 4px; }
.rating { display: flex; align-items: center; gap: 4px; font-weight: 600; color: var(--color-black); }

/* --- FEATURES SECTION (CENTERED LAYOUT) --- */
.features { 
    padding: 6rem 4rem; 
    background: #fff; 
    text-align: center;
}

.features-header {
    max-width: 800px;
    margin: 0 auto 5rem auto; 
}
.features-header h2 {
    font-size: 2.8rem;
    font-weight: 800;
    line-height: 1.2;
    color: var(--color-black);
    margin-bottom: 1rem;
}
.features-header p {
    color: var(--color-gray);
    font-size: 1.1rem;
    line-height: 1.6;
    max-width: 600px;
    margin: 0 auto;
}

/* 3 Columns Row */
.features-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 3rem;
    max-width: 1200px;
    margin: 0 auto;
}
.feature-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
}
.feature-icon {
    font-size: 2.5rem;
    color: var(--color-black);
    margin-bottom: 0.5rem;
    width: 80px;
    height: 80px;
    background: #f8f8f8;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.feature-title { font-size: 1.3rem; font-weight: 700; color: var(--color-black); }
.feature-desc { font-size: 1rem; color: var(--color-gray); line-height: 1.6; max-width: 300px; }

/* --- FOOTER --- */
footer { background: #111; color: #fff; padding: 5rem 4rem 2rem; }
.footer-grid {
  display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 3rem;
  padding-bottom: 4rem; border-bottom: 1px solid #333;
}
.footer-col h4 { font-size: 1.1rem; margin-bottom: 1.5rem; color: #fff; }
.footer-col p { color: #888; line-height: 1.6; max-width: 300px; }
.footer-links { list-style: none; display: flex; flex-direction: column; gap: 0.8rem; }
.footer-links a { color: #888; transition: color 0.2s; }
.footer-links a:hover { color: #fff; }
.footer-bottom { padding-top: 2rem; display: flex; justify-content: space-between; align-items: center; color: #666; font-size: 0.9rem; }
.social-icons { display: flex; gap: 1.5rem; font-size: 1.2rem; }

/* --- MODAL --- */
.modal-overlay {
  position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); 
  z-index: 9999; display: flex; justify-content: center; align-items: center; 
  padding: 20px; overflow-y: auto; backdrop-filter: blur(8px);
  opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease;
}
.modal-overlay.active { opacity: 1; visibility: visible; }
.modal-content {
  background: #fff; width: 100%; max-width: 900px; max-height: 90vh; 
  overflow-y: auto; border-radius: 24px; position: relative;
  display: grid; grid-template-columns: 1fr 1fr;
  box-shadow: 0 25px 50px rgba(0,0,0,0.3); margin: auto;
  transform: scale(0.95); opacity: 0;
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
}
.modal-overlay.active .modal-content { transform: scale(1); opacity: 1; }
.modal-image { background-color: #eee; background-size: cover; background-position: center; min-height: 300px; }
.modal-details { padding: 2.5rem; }
.close-modal {
  position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.8);
  color: #000; width: 36px; height: 36px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; z-index: 10; font-size: 1.2rem; transition: 0.2s;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.close-modal:hover { transform: scale(1.1); background: #fff; }
.modal-title { font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; line-height: 1.2; }
.modal-meta { display: flex; gap: 15px; color: #666; font-size: 0.95rem; margin-bottom: 2rem; }
.section-head { font-size: 0.9rem; font-weight: 700; margin-top: 1.5rem; margin-bottom: 0.8rem; color: #111; text-transform: uppercase; letter-spacing: 1px; }
.ingredient-list { list-style: none; }
.ingredient-list li { padding: 6px 0; border-bottom: 1px solid #f5f5f5; font-size: 0.95rem; color: #444; display: flex; align-items: center; gap: 10px; }
.ingredient-list li:before { content:"•"; color: #FFB800; font-weight: bold; }
.step-list { list-style: none; counter-reset: step; }
.step-list li { position: relative; padding-left: 30px; margin-bottom: 12px; font-size: 0.95rem; color: #444; line-height: 1.6; }
.step-list li:before { counter-increment: step; content: counter(step); position: absolute; left: 0; top: 2px; width: 20px; height: 20px; background: #eee; color: #666; border-radius: 50%; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }

/* Responsive */
@media(max-width:768px){
  nav { padding:1rem; flex-direction:column; gap:1rem; }
  .nav-left { flex-direction: column; }
  .mega-menu { display: none; } 
  .recommended { padding: 2rem; }
  .modal-content { grid-template-columns: 1fr; max-height: 85vh; }
  .modal-image { height: 200px; min-height: 200px; }
  .footer-grid { grid-template-columns: 1fr; gap: 2rem; }
  .footer-bottom { flex-direction: column; gap: 1rem; }
  .scroll-container { padding-right: 20px; }
  
  /* Features Mobile Update */
  .features-header { max-width: 100%; margin-bottom: 3rem; }
  .features-header h2 { font-size: 2.2rem; }
  .features-list { grid-template-columns: 1fr; gap: 3rem; }
  .features { padding: 4rem 2rem; }
}
</style>
</head>

<body>

<nav>
  <div class="nav-left">
    <div class="logo">TasteBite</div>
    <div class="nav-links">
      <div class="nav-item active" title="Personalized picks just for you" onclick="filterRecipes('all')">Discover</div>
      
      <div class="nav-item">
        Categories
        <div class="mega-menu">
            <a href="category.php?type=italian" class="mega-item">
                <div class="mega-icon bg-italian">🍝</div>
                <div class="mega-text"><h4>Italian</h4><p>Pasta, Pizza & Risotto</p></div>
            </a>
            <a href="category.php?type=asian" class="mega-item">
                <div class="mega-icon bg-asian">🍜</div>
                <div class="mega-text"><h4>Asian</h4><p>Stir-fry, Sushi & Ramen</p></div>
            </a>
            <a href="category.php?type=healthy" class="mega-item">
                <div class="mega-icon bg-healthy">🥗</div>
                <div class="mega-text"><h4>Healthy</h4><p>Salads, Keto & Low Cal</p></div>
            </a>
            <a href="category.php?type=desserts" class="mega-item">
                <div class="mega-icon bg-dessert">🍰</div>
                <div class="mega-text"><h4>Desserts</h4><p>Cakes, Cookies & Pies</p></div>
            </a>
            <a href="category.php?type=mexican" class="mega-item">
                <div class="mega-icon bg-mexican">🌮</div>
                <div class="mega-text"><h4>Mexican</h4><p>Tacos, Burritos & Salsa</p></div>
            </a>
            <a href="category.php?type=quick" class="mega-item">
                <div class="mega-icon bg-quick">⚡</div>
                <div class="mega-text"><h4>Quick & Easy</h4><p>Ready in 20 mins</p></div>
            </a>
        </div>
      </div>
      
      <div class="nav-item">Collections</div>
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
      <a href="r1.html" class="logout">Logout</a>
    </div>
  </div>
</nav>

<section class="hero">
  <h1>Discover recipes you'll <span class="highlight">love</span></h1>
  <p>Personalized recommendations based on your preferences and cooking skills.</p>
</section>

<section class="collections-section">
    <div class="section-head-row">
        <h2 class="section-title">Curated Collections 💎</h2>
        <div style="display:flex; gap:10px;">
             <i class="ri-arrow-left-circle-fill" style="font-size:1.8rem; color:#eee; cursor:pointer"></i>
             <i class="ri-arrow-right-circle-fill" style="font-size:1.8rem; color:#1a1a1a; cursor:pointer"></i>
        </div>
    </div>
    
    <div class="scroll-container">
        <div class="collection-card" onclick="filterRecipes('beginner', this)">
            <img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=600&q=80" class="collection-bg">
            <div class="collection-overlay">
                <div class="coll-badge">Simple</div>
                <h3 class="coll-title">Beginner Friendly</h3>
                <p class="coll-desc">Easy wins for new cooks</p>
            </div>
        </div>
        <div class="collection-card" onclick="filterRecipes('protein', this)">
            <img src="https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=600&q=80" class="collection-bg">
            <div class="collection-overlay">
                <div class="coll-badge">Healthy</div>
                <h3 class="coll-title">High Protein</h3>
                <p class="coll-desc">Fuel for your workouts</p>
            </div>
        </div>
        <div class="collection-card" onclick="filterRecipes('romantic', this)">
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=600&q=80" class="collection-bg">
            <div class="collection-overlay">
                <div class="coll-badge">Romantic</div>
                <h3 class="coll-title">Date Night</h3>
                <p class="coll-desc">Impress your special someone</p>
            </div>
        </div>
        <div class="collection-card" onclick="filterRecipes('kid', this)">
            <img src="https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=600&q=80" class="collection-bg">
            <div class="collection-overlay">
                <div class="coll-badge">Family</div>
                <h3 class="coll-title">Kid Approved</h3>
                <p class="coll-desc">No more picky eaters</p>
            </div>
        </div>
    </div>
</section>

<section class="categories">
  <h2 class="section-title" style="margin-bottom:1.5rem">Browse by Category</h2>
  <div class="grid">
    <a href="category.php?type=italian" class="card">
        <div class="card-icon">🍝</div>
        <div class="card-title">Italian</div>
        <div class="card-count">324 recipes</div>
    </a>
    <a href="category.php?type=asian" class="card">
        <div class="card-icon">🍜</div>
        <div class="card-title">Asian</div>
        <div class="card-count">512 recipes</div>
    </a>
    <a href="category.php?type=healthy" class="card">
        <div class="card-icon">🥗</div>
        <div class="card-title">Healthy</div>
        <div class="card-count">289 recipes</div>
    </a>
    <a href="category.php?type=desserts" class="card">
        <div class="card-icon">🍰</div>
        <div class="card-title">Desserts</div>
        <div class="card-count">186 recipes</div>
    </a>
    <a href="category.php?type=mexican" class="card">
        <div class="card-icon">🌮</div>
        <div class="card-title">Mexican</div>
        <div class="card-count">143 recipes</div>
    </a>
    <a href="category.php?type=quick" class="card">
        <div class="card-icon">⚡</div>
        <div class="card-title">Quick</div>
        <div class="card-count">267 recipes</div>
    </a>
  </div>
</section>

<section class="recommended" id="recipeSection">
  <div class="section-header">
      <div>
        <h2 class="section-title" id="gridTitle">Discover</h2>
        <p class="section-subtitle" id="gridSubtitle">Trending recipes picked for you</p>
      </div>
      
      <select class="sort-select">
          <option>Recommended</option>
          <option>Trending Now 🔥</option>
          <option>Newest Arrivals</option>
          <option>Quick & Easy</option>
      </select>
  </div>

  <div class="recipe-grid" id="recipeGrid">
      </div>
</section>

<section class="features">
  <div class="features-header">
      <h2 class="section-title">Why choose TasteBite?</h2>
      <p class="section-subtitle">
        Everything you need to plan, cook, and enjoy delicious meals tailored to your lifestyle.
      </p>
  </div>
  
  <div class="features-list">
    <div class="feature-item">
      <div class="feature-icon"><i class="ri-brain-line"></i></div>
      <h3 class="feature-title">Smart Recommendations</h3>
      <p class="feature-desc">AI-powered suggestions that learn your taste and adapt to your preferences over time.</p>
    </div>
    
    <div class="feature-item">
      <div class="feature-icon"><i class="ri-calendar-check-line"></i></div>
      <h3 class="feature-title">Meal Planning</h3>
      <p class="feature-desc">Plan your week with auto-generated shopping lists and nutritional tracking.</p>
    </div>
    
    <div class="feature-item">
      <div class="feature-icon"><i class="ri-group-line"></i></div>
      <h3 class="feature-title">Community Recipes</h3>
      <p class="feature-desc">Share your creations and discover authentic recipes from home cooks worldwide.</p>
    </div>
  </div>
</section>

<footer>
  <div class="footer-grid">
    <div class="footer-col">
      <h4 style="font-size:1.4rem; font-weight:700;">TasteBite</h4>
      <p>Discover, cook, and share delicious recipes with a community of food lovers.</p>
    </div>
    <div class="footer-col">
      <h4>Product</h4>
      <ul class="footer-links">
        <li><a href="#">Features</a></li>
        <li><a href="#">Pricing</a></li>
        <li><a href="#">API</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <ul class="footer-links">
        <li><a href="#">About</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Careers</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Legal</h4>
      <ul class="footer-links">
        <li><a href="#">Privacy</a></li>
        <li><a href="#">Terms</a></li>
        <li><a href="#">Cookies</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div>&copy; 2026 TasteBite. All rights reserved.</div>
    <div class="social-icons">
      <a href="#"><i class="ri-twitter-line"></i></a>
      <a href="#"><i class="ri-instagram-line"></i></a>
      <a href="#"><i class="ri-youtube-line"></i></a>
    </div>
  </div>
</footer>

<div class="modal-overlay" id="recipeModal" onclick="closeModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="close-modal" onclick="closeModal(event)">&times;</div>
        
        <div class="modal-image" id="modalImg"></div>
        
        <div class="modal-details">
            <h2 class="modal-title" id="modalTitle">Recipe Title</h2>
            <div class="modal-meta">
                <span id="modalTime"><i class="ri-time-line"></i> 30 mins</span>
                <span id="modalCal"><i class="ri-fire-line"></i> 500 cal</span>
                <span id="modalRating"><i class="ri-star-fill" style="color:#FFB800"></i> 4.8</span>
            </div>

            <div class="section-head">Ingredients</div>
            <ul class="ingredient-list" id="modalIng"></ul>

            <div class="section-head">Instructions</div>
            <ol class="step-list" id="modalSteps"></ol>
        </div>
    </div>
</div>

<script>
// --- RECIPE DATABASE (Expanded) ---
const recipes = [
    {
        id: 1, tags: ['italian', 'dinner'], collection: 'beginner',
        title: "Creamy Tuscan Chicken",
        img: "https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=600&q=80",
        time: "35 min", cal: "420 cal", rating: "4.8",
        ingredients: ["2 Chicken Breasts", "1 cup Heavy Cream", "1/2 cup Sun-dried Tomatoes", "Spinach"],
        steps: ["Sear chicken.", "Sauté garlic & tomatoes.", "Add cream & simmer.", "Add spinach."]
    },
    {
        id: 2, tags: ['asian', 'spicy'], collection: 'protein',
        title: "Thai Basil Stir-Fry",
        img: "https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=600&q=80",
        time: "20 min", cal: "380 cal", rating: "4.6",
        ingredients: ["200g Minced Pork/Chicken", "Basil", "Chilies", "Garlic", "Soy Sauce"],
        steps: ["Fry garlic/chilies.", "Add meat.", "Add sauces.", "Toss basil."]
    },
    {
        id: 3, tags: ['healthy', 'vegan'], collection: 'protein',
        title: "Mediterranean Bowl",
        img: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80",
        time: "25 min", cal: "340 cal", rating: "4.9",
        ingredients: ["Quinoa", "Falafel", "Hummus", "Cucumber", "Tomatoes"],
        steps: ["Cook quinoa.", "Chop veggies.", "Assemble bowl.", "Drizzle dressing."]
    },
    {
        id: 4, tags: ['dessert', 'italian'], collection: 'romantic',
        title: "Classic Tiramisu",
        img: "https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=600&q=80",
        time: "45 min", cal: "450 cal", rating: "4.7",
        ingredients: ["Ladyfingers", "Mascarpone", "Espresso", "Cocoa", "Sugar"],
        steps: ["Dip ladyfingers.", "Mix cream.", "Layer.", "Dust cocoa."]
    },
    // -- NEW COLLECTION RECIPES --
    {
        id: 5, tags: ['beginner', 'pasta'], collection: 'beginner',
        title: "One-Pot Tomato Pasta",
        img: "https://images.unsplash.com/photo-1626844131082-256783844137?auto=format&fit=crop&w=600&q=80",
        time: "15 min", cal: "320 cal", rating: "4.5",
        ingredients: ["Spaghetti", "Cherry Tomatoes", "Basil", "Garlic", "Olive Oil"],
        steps: ["Boil water with salt.", "Cook pasta.", "Sauté tomatoes and garlic.", "Toss pasta in sauce."]
    },
    {
        id: 6, tags: ['beginner', 'breakfast'], collection: 'beginner',
        title: "Avocado Toast",
        img: "https://images.unsplash.com/photo-1588137372308-15f75323a399?auto=format&fit=crop&w=600&q=80",
        time: "10 min", cal: "250 cal", rating: "4.8",
        ingredients: ["Sourdough Bread", "Ripe Avocado", "Red Pepper Flakes", "Lemon", "Salt"],
        steps: ["Toast bread.", "Mash avocado with lemon & salt.", "Spread on toast.", "Sprinkle flakes."]
    },
    {
        id: 7, tags: ['protein', 'dinner'], collection: 'protein',
        title: "Grilled Salmon & Asparagus",
        img: "https://images.unsplash.com/photo-1467003909585-2f8a7270028d?auto=format&fit=crop&w=600&q=80",
        time: "25 min", cal: "450 cal", rating: "4.9",
        ingredients: ["Salmon Fillet", "Asparagus Bunch", "Lemon", "Garlic Butter"],
        steps: ["Season salmon.", "Grill 4 mins per side.", "Sauté asparagus in garlic butter.", "Serve with lemon."]
    },
    {
        id: 8, tags: ['romantic', 'dinner'], collection: 'romantic',
        title: "Steak Frites",
        img: "https://images.unsplash.com/photo-1600891964092-4316c288032e?auto=format&fit=crop&w=600&q=80",
        time: "40 min", cal: "600 cal", rating: "4.9",
        ingredients: ["Ribeye Steak", "Potatoes", "Rosemary", "Butter", "Garlic"],
        steps: ["Season steak generously.", "Sear in cast iron.", "Baste with butter/herbs.", "Fry potatoes until crispy."]
    },
    {
        id: 9, tags: ['kid', 'lunch'], collection: 'kid',
        title: "Homemade Mini Pizzas",
        img: "https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=600&q=80",
        time: "20 min", cal: "300 cal", rating: "4.7",
        ingredients: ["English Muffins", "Pizza Sauce", "Mozzarella Cheese", "Pepperoni"],
        steps: ["Split muffins.", "Spread sauce.", "Top with cheese & pepperoni.", "Bake at 400F for 10 mins."]
    },
    {
        id: 10, tags: ['kid', 'dinner'], collection: 'kid',
        title: "Creamy Mac & Cheese",
        img: "https://images.unsplash.com/photo-1543339308-43e59d6b73a6?auto=format&fit=crop&w=600&q=80",
        time: "25 min", cal: "410 cal", rating: "4.6",
        ingredients: ["Macaroni", "Cheddar Cheese", "Milk", "Butter", "Flour"],
        steps: ["Boil pasta.", "Make roux with butter/flour.", "Whisk in milk & cheese.", "Stir in pasta."]
    }
];

// --- RENDER FUNCTIONS ---
const grid = document.getElementById('recipeGrid');

function renderRecipes(filterType = 'all') {
    grid.innerHTML = "";
    
    // Filter array
    const filtered = recipes.filter(r => {
        if (filterType === 'all') return true;
        return r.collection === filterType || r.tags.includes(filterType);
    });

    if(filtered.length === 0) {
        grid.innerHTML = "<p style='grid-column:1/-1; text-align:center; color:#888;'>No recipes found.</p>";
        return;
    }

    filtered.forEach(r => {
        const card = `
        <div class="recipe-card" onclick="openRecipe(${r.id})">
          <div class="card-image" style="background-image: url('${r.img}');">
            <span class="tag">${r.tags[0].toUpperCase()}</span>
            <div class="heart-btn" onclick="toggleHeart(event, this)"><i class="ri-heart-line"></i></div>
          </div>
          <div class="card-details">
            <div class="recipe-title">${r.title}</div>
            <div class="recipe-desc">Delicious ${r.tags.join(', ')} recipe perfectly curated for you.</div>
            <div class="meta-row">
              <div class="meta-left"><span class="meta-item"><i class="ri-time-line"></i> ${r.time}</span><span class="meta-item"><i class="ri-fire-line"></i> ${r.cal}</span></div>
              <div class="rating"><i class="ri-star-fill" style="color:#FFB800"></i> ${r.rating}</div>
            </div>
          </div>
        </div>
        `;
        grid.innerHTML += card;
    });
}

// --- FILTERING LOGIC ---
function filterRecipes(type, element) {
    // 1. Highlight the card visually
    if (element) {
        document.querySelectorAll('.collection-card').forEach(c => c.classList.remove('active-collection'));
        element.classList.add('active-collection');
    }

    // 2. Scroll to grid smoothly
    if (type !== 'all') {
        document.getElementById('recipeSection').scrollIntoView({behavior: 'smooth'});
    }

    // 3. Update Text
    const title = document.getElementById('gridTitle');
    const sub = document.getElementById('gridSubtitle');
    
    if (type === 'beginner') { title.innerText = "Beginner Friendly"; sub.innerText = "Simple, delicious recipes anyone can make."; }
    else if (type === 'protein') { title.innerText = "High Protein"; sub.innerText = "Fuel your body with these power-packed meals."; }
    else if (type === 'romantic') { title.innerText = "Date Night"; sub.innerText = "Impress your partner with these culinary delights."; }
    else if (type === 'kid') { title.innerText = "Kid Approved"; sub.innerText = "Yummy meals even the pickiest eaters will love."; }
    else { title.innerText = "Discover"; sub.innerText = "Trending recipes picked for you."; }

    // 4. Render
    renderRecipes(type);
}

// --- MODAL & UTILS ---
function toggleHeart(e, btn) {
    e.stopPropagation();
    const icon = btn.querySelector('i');
    if (btn.classList.contains('liked')) {
        btn.classList.remove('liked');
        icon.classList.remove('ri-heart-fill');
        icon.classList.add('ri-heart-line');
    } else {
        btn.classList.add('liked');
        icon.classList.remove('ri-heart-line');
        icon.classList.add('ri-heart-fill');
    }
}

function openRecipe(id) {
    const r = recipes.find(x => x.id === id);
    if(!r) return;

    document.getElementById('modalTitle').innerText = r.title;
    document.getElementById('modalImg').style.backgroundImage = `url('${r.img}')`;
    document.getElementById('modalTime').innerHTML = `<i class="ri-time-line"></i> ${r.time}`;
    document.getElementById('modalCal').innerHTML = `<i class="ri-fire-line"></i> ${r.cal}`;
    document.getElementById('modalRating').innerHTML = `<i class="ri-star-fill" style="color:#FFB800"></i> ${r.rating}`;

    const ingList = document.getElementById('modalIng');
    ingList.innerHTML = "";
    r.ingredients.forEach(ing => ingList.innerHTML += `<li>${ing}</li>`);

    const stepsList = document.getElementById('modalSteps');
    stepsList.innerHTML = "";
    r.steps.forEach(step => stepsList.innerHTML += `<li>${step}</li>`);

    document.getElementById('recipeModal').classList.add('active');
    document.body.classList.add('modal-open');
}

function closeModal(event) {
    document.getElementById('recipeModal').classList.remove('active');
    document.body.classList.remove('modal-open');
}

// Init
window.onload = () => {
    renderRecipes('all');
};
</script>
</body>
</html>