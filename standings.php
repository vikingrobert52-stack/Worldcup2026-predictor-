<?php
require_once 'config.php';
require_once 'models/User.php';
$users = User::getLeaderboard($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Classement</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>🏅 Classement général</h2>
<table class="table table-striped table-hover">
<thead class="table-dark"><tr><th>#</th><th>Joueur</th><th>Points</th></tr></thead>
<tbody>
<?php $pos=1; foreach($users as $u): ?>
<tr <?= $pos==1 ? 'class="table-warning"' : '' ?>>
    <td><?=$pos++?></td><td><?=htmlspecialchars($u['username'])?></td><td><strong><?=$u['points']?></strong></td>
</tr>
<?php endforeach; ?>
<?php if(empty($users)): ?>
    <tr><td colspan="3" class="text-center">Aucun joueur pour le moment.</td></tr>
<?php endif; ?>
</tbody></table>
<p><a href="dashboard">← Retour</a></p>
</body>
</html>