<?php
require 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['user_id'])) header("Location: login.php");
$user_id = $_SESSION['user_id'];

// Voting enabled
$voting_enabled = $pdo->query("SELECT voting_enabled FROM settings WHERE id=1")->fetch()['voting_enabled'] ?? 0;
$stmt = $pdo->prepare("SELECT has_voted_feminine, has_voted_masculine FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Candidates
$miss_candidates = $pdo->query("SELECT * FROM candidates WHERE type='feminine' ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$master_candidates = $pdo->query("SELECT * FROM candidates WHERE type='masculine' ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

// AJAX vote
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['candidate_id'], $_POST['category'])){
    header('Content-Type: application/json');
    if(!$voting_enabled){ echo json_encode(['success'=>false,'message'=>'Le vote est actuellement fermé.']); exit; }

    $candidate_id = (int)$_POST['candidate_id'];
    $category = $_POST['category']==='feminine'?'feminine':'masculine';
    $has_voted = $category==='feminine'?$user['has_voted_feminine']:$user['has_voted_masculine'];
    if($has_voted){ echo json_encode(['success'=>false,'message'=>'Vous avez déjà voté pour cette catégorie.']); exit; }

    try{
        $pdo->beginTransaction();
        $stmt=$pdo->prepare("INSERT INTO votes (user_id, candidate_id, vote_type) VALUES (?,?,?)");
        $stmt->execute([$user_id,$candidate_id,$category]);
        $stmt=$pdo->prepare("UPDATE users SET has_voted_{$category}=1 WHERE id=?");
        $stmt->execute([$user_id]);
        $pdo->commit();
        echo json_encode(['success'=>true,'message'=>'Votre vote a été enregistré. Merci !']);
    }catch(Exception $e){
        $pdo->rollBack();
        echo json_encode(['success'=>false,'message'=>'Erreur serveur, veuillez réessayer.']);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vote Miss & Master IPD Bafoussam 2025</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {background:#fdf7fb; font-family:'Poppins',sans-serif;}
header{background:#fff; border-bottom:1px solid #eee;}
footer{background:#5f3dc4; color:#fcd34d;}
.hero{background:linear-gradient(135deg,#5f3dc4,#d63384,#fcd34d); color:#fff; padding:4rem 0; text-align:center;}
.hero h1{font-size:2.5rem; font-weight:700;}
.hero p{font-size:1.2rem; margin-bottom:2rem;}
.btn-hero{background:#fcd34d; color:#5f3dc4; font-weight:700; border-radius:10px; padding:.8rem 1.5rem; transition:.3s;}
.btn-hero:hover{background:#ffe16a; transform:scale(1.05);}
.card{border-radius:20px; overflow:hidden; transition:.3s; box-shadow:0 8px 20px rgba(0,0,0,0.1);}
.card img{height:250px; object-fit:cover;}
.card:hover{transform:scale(1.02);}
.card-title{font-weight:600; color:#5f3dc4;}
.card-subtitle{color:#d63384; font-weight:500;}
.card-overlay{position:absolute; bottom:0; left:0; right:0; padding:.5rem; background:linear-gradient(0deg, rgba(95,61,196,0.8), transparent); color:#fff; font-weight:500;}
.vote-btn{background:#5f3dc4; color:#fff; font-weight:600; border-radius:10px; transition:.3s;}
.vote-btn:hover{background:#4827a0; transform:scale(1.05);}
.alert{border-radius:10px;}
.section-title{color:#5f3dc4; margin-bottom:1.5rem;}
</style>
</head>
<body>

<header class="sticky-top py-3 shadow-sm">
<div class="container d-flex justify-content-between align-items-center">
<h2 class="mb-0 fw-bold">Concours Miss & Master IPD Bafoussam 2025</h2>
<a href="logout.php" class="btn btn-outline-dark">Déconnexion</a>
</div>
</header>

<main class="flex-grow-1">

<div class="hero">
<h1>Élisez votre <span class="text-yellow">Miss & Master 2025</span></h1>
<p>Votez maintenant pour vos favoris. Une seule voix par catégorie compte !</p>
<a href="#candidates" class="btn btn-hero">Commencer à Voter</a>
</div>

<div class="container py-5" id="candidates">

<h2 class="text-center section-title">Miss</h2>
<?php if($user['has_voted_feminine']): ?>
<div class="alert alert-info text-center">Vous avez déjà voté pour les Miss.</div>
<?php else: ?>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 justify-content-center mb-5">
<?php foreach($miss_candidates as $c):
$photo = (!empty($c['photo']) && file_exists("img/".$c['photo']))?"img/".$c['photo']:"img/default.png"; ?>
<div class="col">
<div class="card position-relative overflow-hidden">
<img src="<?=$photo?>" alt="<?=$c['name']?>">
<div class="card-overlay">Miss #<?=$c['id']?></div>
<div class="card-body text-center">
<h5 class="card-title"><?=$c['name']?></h5>
<button class="vote-btn w-100" data-category="feminine" data-candidate="<?=$c['id']?>">Voter</button>
</div>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<h2 class="text-center section-title">Master</h2>
<?php if($user['has_voted_masculine']): ?>
<div class="alert alert-info text-center">Vous avez déjà voté pour les Master.</div>
<?php else: ?>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 justify-content-center mb-5">
<?php foreach($master_candidates as $c):
$photo = (!empty($c['photo']) && file_exists("img/".$c['photo']))?"img/".$c['photo']:"img/default.png"; ?>
<div class="col">
<div class="card position-relative overflow-hidden">
<img src="<?=$photo?>" alt="<?=$c['name']?>">
<div class="card-overlay">Master #<?=$c['id']?></div>
<div class="card-body text-center">
<h5 class="card-title"><?=$c['name']?></h5>
<button class="vote-btn w-100" data-category="masculine" data-candidate="<?=$c['id']?>">Voter</button>
</div>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<div id="vote-message" class="alert mt-4 text-center d-none"></div>

</div>
</main>

<footer class="text-center py-4">
<p>© 2025 Concours Miss & Master IPD Bafoussam. Conçu par <strong>ZAMBOU S. Lenz</strong></p>
</footer>

<script>
document.querySelectorAll('.vote-btn').forEach(btn=>{
btn.addEventListener('click', ()=>{
    const candidate_id=btn.dataset.candidate;
    const category=btn.dataset.category;

    fetch('',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:new URLSearchParams({candidate_id, category})
    })
    .then(r=>r.json())
    .then(data=>{
        const msg=document.getElementById('vote-message');
        msg.textContent=data.message;
        msg.className='alert mt-4 text-center';
        msg.classList.add(data.success?'alert-success':'alert-danger');
        if(data.success) document.querySelectorAll(`.vote-btn[data-category="${category}"]`).forEach(b=>b.disabled=true);
    }).catch(()=>alert('Erreur réseau ou serveur.'));
});
});
</script>
</body>
</html>
