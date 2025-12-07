<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

if(session_status() === PHP_SESSION_NONE) session_start();
ob_start();
header('Content-Type: application/json');

require __DIR__ . '/config.php';

function sendJSON($data){
    ob_clean();
    echo json_encode($data);
    exit;
}

// Vérifier utilisateur connecté
if(!isset($_SESSION['user_id'])) sendJSON(['success'=>false,'error'=>'Non connecté.']);
$user_id = $_SESSION['user_id'];

// Récupérer utilisateur
$stmt = $pdo->prepare("SELECT has_voted_feminine, has_voted_masculine FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$user) sendJSON(['success'=>false,'error'=>'Utilisateur introuvable.']);

// Vérifier vote activé
$settings = $pdo->query("SELECT voting_enabled FROM settings WHERE id=1")->fetch(PDO::FETCH_ASSOC);
if(!$settings || !$settings['voting_enabled']) sendJSON(['success'=>false,'error'=>'Vote fermé.']);

// Lire JSON reçu
$data = json_decode(file_get_contents('php://input'), true);
if(!isset($data['candidate_id'],$data['category'])) sendJSON(['success'=>false,'error'=>'Candidat ou catégorie non spécifié.']);

$candidate_id = (int)$data['candidate_id'];
$category = $data['category'];
if(!in_array($category,['feminine','masculine'])) sendJSON(['success'=>false,'error'=>'Catégorie invalide.']);

// Vérifier si l'utilisateur a déjà voté pour cette catégorie
if(($category==='feminine' && $user['has_voted_feminine']) || ($category==='masculine' && $user['has_voted_masculine'])){
    sendJSON(['success'=>false,'error'=>'Vous avez déjà voté pour cette catégorie.']);
}

// Vérifier candidat existant
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE id=? AND type=?");
$stmt->execute([$candidate_id,$category]);
$candidate = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$candidate) sendJSON(['success'=>false,'error'=>'Candidat introuvable.']);

// Enregistrer vote
try{
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO votes (user_id,candidate_id,vote_type) VALUES (?,?,?)");
    $stmt->execute([$user_id,$candidate_id,$category]);

    $stmt = $pdo->prepare($category==='feminine' ? "UPDATE users SET has_voted_feminine=1 WHERE id=?" : "UPDATE users SET has_voted_masculine=1 WHERE id=?");
    $stmt->execute([$user_id]);

    $pdo->commit();
    sendJSON(['success'=>true,'message'=>"Vote pour {$candidate['name']} enregistré !"]);
}catch(PDOException $e){
    $pdo->rollBack();
    sendJSON(['success'=>false,'error'=>'Erreur lors de l\'enregistrement du vote.']);
}
?>
