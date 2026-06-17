<?php
require_once '../config.php';
require_once '../models/Match.php';
require_once '../models/Prediction.php';
if(($_SESSION['user']['role'] ?? '') !== 'admin') die('⛔ Accès réservé aux administrateurs.');
$matches = MatchModel::getAll($pdo);
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['recalc'])) {
    Prediction::calculatePoints($pdo);
    $msg = '✅ Points recalculés.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin – Résultats</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>⚙️ Administration – Saisie des résultats réels</h2>
<?php if(isset($msg)): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
<form method="post" class="mb-3"><button type="submit" name="recalc" class="btn btn-warning">🔄 Recalculer tous les points</button></form>
<?php foreach($matches as $m): ?>
<form method="post" action="result_save" class="row g-2 mb-2 align-items-center border p-2 bg-light">
  <div class="col-auto fw-bold"><?= htmlspecialchars($m['team1']) ?></div>
  <div class="col-1"><input type="number" name="goals1" min="0" class="form-control form-control-sm" value="<?= $m['goals1'] ?? '' ?>" required></div>
  <div class="col-auto">–</div>
  <div class="col-1"><input type="number" name="goals2" min="0" class="form-control form-control-sm" value="<?= $m['goals2'] ?? '' ?>" required></div>
  <div class="col-auto fw-bold"><?= htmlspecialchars($m['team2']) ?></div>
  <div class="col-auto"><small class="text-muted"><?= $m['group_name'] ?> – <?= $m['stage'] ?></small></div>
  <input type="hidden" name="match_id" value="<?= $m['id'] ?>">
  <div class="col-auto"><button type="submit" class="btn btn-sm btn-success">✓ Enregistrer</button></div>
</form>
<?php endforeach; ?>
<p class="mt-3"><a href="../dashboard">← Retour au site</a></p>
</body>
</html>