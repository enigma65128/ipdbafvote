<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars(strip_tags($_POST['username'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');

    if (!$username || !$email) {
        $error = "Veuillez remplir tous les champs correctement.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = "Ce nom d'utilisateur ou cet email est déjà utilisé.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (username, email) VALUES (?, ?)");
            $stmt->execute([$username, $email]);
            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription - Concours Miss/Master</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {background:#fdf7fb; font-family:'Poppins',sans-serif;}
header{background:#fff; border-bottom:1px solid #eee;}
footer{background:#5f3dc4; color:#fcd34d;}
.btn-purple{background:#5f3dc4; color:#fff; font-weight:600; border-radius:10px; transition:0.3s;}
.btn-purple:hover{background:#4827a0; transform:scale(1.05);}
.card-register{border-radius:20px; padding:2rem; box-shadow:0 8px 20px rgba(0,0,0,0.1); transition:0.3s;}
.card-register:hover{transform:scale(1.02); box-shadow:0 12px 25px rgba(0,0,0,0.15);}
.text-purple{color:#5f3dc4; font-weight:600;}
.bg-gray-light{background:#f7f5f9;}
.form-label{color:#5f3dc4; font-weight:500;}
a.text-purple:hover{color:#4827a0; text-decoration:underline;}
</style>
</head>
<body class="min-vh-100 d-flex flex-column">

<header class="sticky-top py-3 shadow-sm">
<div class="container d-flex justify-content-between align-items-center">
<a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none">
<span class="crown-icon">👑</span>
<span class="fw-bold fs-4">Concours Miss & Master IPD Bafoussam</span>
</a>
</div>
</header>

<main class="flex-grow-1 py-5 bg-gray-light">
<div class="container">
<h1 class="text-center fs-2 fw-bold mb-5">Inscription</h1>
<div class="row justify-content-center">
<div class="col-md-6 col-lg-4">
<div class="card-register bg-white">
<?php if (isset($error)) : ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>
<form method="POST">
<div class="mb-3">
<label for="username" class="form-label">Nom d'utilisateur</label>
<input type="text" class="form-control" id="username" name="username" required>
</div>
<div class="mb-3">
<label for="email" class="form-label">Email</label>
<input type="email" class="form-control" id="email" name="email" required>
</div>
<div class="text-center">
<button type="submit" class="btn btn-purple w-100">S'inscrire</button>
</div>
</form>
<p class="text-center mt-3">
Déjà un compte ? <a href="login.php" class="text-purple">Se connecter</a>
</p>
</div>
</div>
</div>
</div>
</main>

<footer class="text-center py-4">
<p>© 2025 Concours Miss & Master IPD Bafoussam. Développé par <strong>ZAMBOU S. Lenz</strong></p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
