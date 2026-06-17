<?php
require_once 'config.php';
require_once 'models/Match.php';
require_once 'models/Prediction.php';
if(!isset($_SESSION['user'])) { header('Location: login'); exit; }
$success = '';
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['pred'])) {
    foreach($_POST['pred'] as $matchId => $scores) {
        Prediction::save($pdo, $_SESSION['user']['id'], $matchId, $scores[1]??0, $scores[2]??0);
    }
    $success = '✅ Pronostics enregistrés avec succès !';
}
$matches = MatchModel::getUpcoming($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mes pronostics</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>✏️ Saisir mes pronostics</h2>
<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if(empty($matches)): ?>
    <div class="alert alert-info">Aucun match en attente pour le moment.</div>
<?php else: ?>
    <form method="post">
    <?php foreach($matches as $m): ?>
        <div class="row mb-2 align-items-center">
            <div class="col-5 text-end fw-bold"><?= htmlspecialchars($m['team1']) ?></div>
            <div class="col-1"><input type="number" name="pred[<?=$m['id']?>][1]" min="0" max="9" class="form-control form-control-sm text-center" required></div>
            <div class="col-auto">–</div>
            <div class="col-1"><input type="number" name="pred[<?=$m['id']?>][2]" min="0" max="9" class="form-control form-control-sm text-center" required></div>
            <div class="col-5 fw-bold"><?= htmlspecialchars($m['team2']) ?></div>
        </div>
    <?php endforeach; ?>
    <button type="submit" class="btn btn-primary mt-3">💾 Enregistrer tous les pronostics</button>
    </form>
<?php endif; ?>
<p class="mt-3"><a href="dashboard">← Retour</a></p>
</body>
</html>