<?php
require 'config.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Concours Miss & Master IPD Bafoussam 2025</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {background:#fdf7fb; font-family:'Poppins',sans-serif;}
header{background:#fff; border-bottom:1px solid #eee;}
footer{background:#5f3dc4; color:#fcd34d;}
.btn-purple{background:#5f3dc4; color:#fff; font-weight:600; border-radius:8px; transition:0.3s;}
.btn-purple:hover{background:#4827a0; transform:scale(1.05);}
.btn-yellow{background:#fcd34d; color:#5f3dc4; font-weight:700; border-radius:10px; transition:0.3s;}
.btn-yellow:hover{background:#ffe16a; transform:scale(1.05);}
.hover-scale:hover{transform:scale(1.05); transition:0.3s;}
.card{border-radius:20px; overflow:hidden; transition:0.3s; box-shadow:0 8px 20px rgba(0,0,0,0.1);}
.card img{height:250px; object-fit:cover;}
.card-title{font-weight:600; color:#5f3dc4;}
.card-subtitle{color:#d63384; font-weight:500;}
.card-overlay{position:absolute; bottom:0; left:0; right:0; padding:0.5rem; background:linear-gradient(0deg, rgba(111,66,193,0.8), transparent); color:#fff; font-weight:500;}
.section-title{color:#5f3dc4; margin-bottom:1.5rem;}
.hero{background:linear-gradient(135deg,#5f3dc4,#d63384,#fcd34d); color:#fff; padding:5rem 0; text-align:center;}
.hero h1{font-size:2.5rem; font-weight:700;}
.hero p{font-size:1.2rem; margin-bottom:2rem;}
.btn-hero{background:#fcd34d; color:#5f3dc4; font-weight:700; border-radius:10px; padding:0.8rem 1.5rem; transition:0.3s;}
.btn-hero:hover{background:#ffe16a; transform:scale(1.05);}
</style>
</head>
<body>

<!-- Header -->
<header class="sticky-top py-3 shadow-sm">
<div class="container d-flex justify-content-between align-items-center">
<h2 class="mb-0 fw-bold">Concours Miss & Master IPD Bafoussam 2025</h2>
<div>
<a href="login.php" class="btn btn-outline-dark">Se Connecter</a>
<a href="login.php" class="btn btn-purple ms-2">S'inscrire</a>
</div>
</div>
</header>

<main class="flex-grow-1">

<!-- Hero Section -->
<section class="hero">
<h1>Élisez votre <span class="text-yellow">Miss & Master 2025</span></h1>
<p>Votez pour vos favoris ! Une seule voix par catégorie.</p>
<a href="#candidats" class="btn btn-hero">Commencer à Voter</a>
</section>

<!-- Features Section -->
<section id="fonctionnalites" class="py-5 bg-white">
<div class="container">
<div class="text-center mb-5">
<h2 class="fs-2 fw-bold section-title">Fonctionnalités Principales</h2>
</div>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
<div class="col">
<div class="bg-purple-light p-4 rounded-xl border border-purple-border hover-scale">
<div class="mb-3 fs-2 text-center">🗳️</div>
<h3 class="fs-4 fw-bold mb-2">Votes Sécurisés</h3>
<p class="text-gray">Système de vote crypté et sécurisé pour garantir l'intégrité des résultats.</p>
</div>
</div>
<div class="col">
<div class="bg-purple-light p-4 rounded-xl border border-purple-border hover-scale">
<div class="mb-3 fs-2 text-center">👥</div>
<h3 class="fs-4 fw-bold mb-2">Gestion des Participants</h3>
<p class="text-gray">Créez et gérez facilement les profils avec photos et informations.</p>
</div>
</div>
<div class="col">
<div class="bg-purple-light p-4 rounded-xl border border-purple-border hover-scale">
<div class="mb-3 fs-2 text-center">🏆</div>
<h3 class="fs-4 fw-bold mb-2">Résultats en Temps Réel</h3>
<p class="text-gray">Suivez l'évolution des votes avec des graphiques et statistiques détaillés.</p>
</div>
</div>
</div>
</div>
</section>

<!-- Participants Section -->
<section id="candidats" class="py-5 bg-gray-light">
<div class="container">
<div class="text-center mb-5">
<h2 class="fs-2 fw-bold section-title">Nos Participants</h2>
<p class="text-gray mx-auto">Découvrez les talentueux participants qui concourent pour les titres de Miss et Master.</p>
</div>
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
<?php
try {
    $stmt = $pdo->query("SELECT id, name, type, photo FROM candidates ORDER BY id ASC");
    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($participants as $p) {
        $name = htmlspecialchars($p['name']);
        $type = htmlspecialchars($p['type']);
        $photoFile = $p['photo'];
        $photo = (!empty($photoFile) && file_exists("img/" . $photoFile))
                 ? "img/" . $photoFile
                 : "img/default.png";
        $typeText = $type === 'feminine' ? 'Miss' : 'Master';
?>
<div class="col">
<div class="card hover-scale position-relative overflow-hidden">
<img src="<?= $photo ?>" alt="<?= $name ?>" class="object-fit-cover w-100 h-100">
<div class="card-overlay"><?= $typeText ?> #<?= $p['id'] ?></div>
<div class="p-3 text-center">
<h5 class="card-title"><?= $name ?></h5>
<p class="card-subtitle"><?= $typeText ?></p>
<a href="login.php" class="btn btn-purple w-100 mt-2">Voir Profil</a>
</div>
</div>
</div>
<?php
    }
} catch (PDOException $e) {
    echo '<p class="text-danger">Erreur lors du chargement des participants : ' . $e->getMessage() . '</p>';
}
?>
</div>
<div class="mt-5 text-center">
<a href="login.php" class="btn btn-purple">Voir Tous les Participants</a>
</div>
</div>
</section>

<!-- Footer -->
<footer id="contact" class="text-center py-4">
<p>© 2025 Concours Miss & Master IPD Bafoussam. Développé par <strong>ZAMBOU S. Lenz</strong></p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
