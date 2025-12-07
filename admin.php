<?php
require 'config.php';

// Déconnexion
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Connexion admin
if (!isset($_SESSION['admin']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = htmlspecialchars(strip_tags($_POST['username']), ENT_QUOTES, 'UTF-8');
    $password = htmlspecialchars(strip_tags($_POST['password']), ENT_QUOTES, 'UTF-8');

    $stmt = $pdo->prepare("SELECT password FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && $password === $admin['password']) {
        $_SESSION['admin'] = true;
    } else {
        $error = "Identifiants incorrects.";
    }
}

// Redirection vers le formulaire si pas connecté
if (!isset($_SESSION['admin'])) :
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
<div class="bg-white p-5 rounded shadow-md" style="width: 400px;">
    <h3 class="mb-4 text-center">Connexion Admin</h3>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nom d'utilisateur</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-purple w-100">Se connecter</button>
    </form>
</div>
</body>
</html>
<?php
exit;
endif;

// --------------------------
// Actions admin (POST)
// --------------------------
if (isset($_POST['add_candidate'])) {
    $name = htmlspecialchars(strip_tags($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $type = $_POST['type'] ?? 'feminine';
    $photo = $_FILES['photo'] ?? null;

    if ($name && $type && $photo && $photo['error'] === 0) {
        $ext = pathinfo($photo['name'], PATHINFO_EXTENSION);
        $filename = uniqid().'.'.$ext;
        move_uploaded_file($photo['tmp_name'], "img/$filename");

        $stmt = $pdo->prepare("INSERT INTO candidates (name, type, photo) VALUES (?, ?, ?)");
        $stmt->execute([$name, $type, $filename]);
        $success = "Candidate ajoutée avec succès.";
    } else {
        $error = "Veuillez remplir tous les champs correctement et sélectionner une photo.";
    }
}

if (isset($_POST['delete_candidate'])) {
    $id = intval($_POST['candidate_id']);
    $stmt = $pdo->prepare("SELECT photo FROM candidates WHERE id = ?");
    $stmt->execute([$id]);
    $photo_file = $stmt->fetchColumn();
    if ($photo_file) unlink("img/$photo_file");
    $stmt = $pdo->prepare("DELETE FROM candidates WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Candidate supprimée avec succès.";
}

if (isset($_POST['toggle_vote'])) {
    $current = $pdo->query("SELECT voting_enabled FROM settings WHERE id=1")->fetchColumn();
    $new = $current ? 0 : 1;
    $stmt = $pdo->prepare("UPDATE settings SET voting_enabled=? WHERE id=1");
    $stmt->execute([$new]);
    $success = $new ? "Vote activé." : "Vote désactivé.";
}

// --------------------------
// Données pour tableau de bord
// --------------------------
$candidates = $pdo->query("SELECT * FROM candidates ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$stats = $pdo->query("
    SELECT c.name, c.type, COUNT(v.id) AS votes
    FROM candidates c
    LEFT JOIN votes v ON v.candidate_id=c.id
    GROUP BY c.id
")->fetchAll(PDO::FETCH_ASSOC);
$voting_enabled = $pdo->query("SELECT voting_enabled FROM settings WHERE id=1")->fetchColumn();
$users = $pdo->query("SELECT username, last_login FROM users ORDER BY last_login DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Tableau de bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<header class="bg-white border-bottom py-3 mb-4">
    <div class="container d-flex justify-content-between">
        <h3>Tableau de bord Admin</h3>
        <form method="post"><button name="logout" class="btn btn-outline-dark">Déconnexion</button></form>
    </div>
</header>

<main class="container mb-5">
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <!-- Ajouter candidate -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Ajouter une candidate/candidat</h5>
            <form method="post" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-5"><input type="text" name="name" class="form-control" placeholder="Nom" required></div>
                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="feminine">Féminine</option>
                        <option value="masculine">Masculin</option>
                    </select>
                </div>
                <div class="col-md-3"><input type="file" name="photo" class="form-control" required></div>
                <div class="col-md-1"><button type="submit" name="add_candidate" class="btn btn-purple w-100">Ajouter</button></div>
            </form>
        </div>
    </div>

    <!-- Liste candidates -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Liste des candidates/candidats</h5>
            <table class="table">
                <thead><tr><th>Photo</th><th>Nom</th><th>Type</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach($candidates as $c): ?>
                    <tr>
                        <td><img src="img/<?php echo $c['photo']; ?>" width="60" class="rounded"></td>
                        <td><?php echo htmlspecialchars($c['name']); ?></td>
                        <td><?php echo $c['type']=='feminine'?'Féminine':'Masculin'; ?></td>
                        <td>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="candidate_id" value="<?php echo $c['id']; ?>">
                                <button name="delete_candidate" class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Statistiques votes -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Statistiques des votes</h5>
            <table class="table">
                <thead><tr><th>Nom</th><th>Type</th><th>Votes</th></tr></thead>
                <tbody>
                <?php foreach($stats as $s): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['name']); ?></td>
                        <td><?php echo $s['type']=='feminine'?'Féminine':'Masculin'; ?></td>
                        <td><?php echo $s['votes']; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Toggle vote -->
    <form method="post" class="text-center mb-4">
        <button name="toggle_vote" class="btn btn-purple">
            <?php echo $voting_enabled ? 'Désactiver le vote' : 'Activer le vote'; ?>
        </button>
    </form>

    <!-- Utilisateurs récents -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Utilisateurs récents</h5>
            <table class="table">
                <thead><tr><th>Nom</th><th>Dernière connexion</th></tr></thead>
                <tbody>
                <?php foreach($users as $u): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo $u['last_login']; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
