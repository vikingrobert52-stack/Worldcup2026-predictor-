<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pronostics CM 2026</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h1>🏆 Coupe du Monde FIFA 2026™ – Pronostics</h1>
<?php if(isset($_SESSION['user'])): ?>
    <div class="alert alert-success">
        👋 Bienvenue, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong> 
        (<?= $_SESSION['user']['role']=='admin' ? 'Administrateur' : 'Joueur' ?>) 
        | <a href="logout" class="alert-link">Déconnexion</a>
    </div>
    <div class="list-group mb-4">
        <a href="predict" class="list-group-item list-group-item-action">✏️ Saisir mes pronostics</a>
        <a href="standings" class="list-group-item list-group-item-action">🏅 Classement général</a>
        <?php if($_SESSION['user']['role']=='admin'): ?>
            <a href="admin" class="list-group-item list-group-item-action list-group-item-warning">⚙️ Administration – Saisie des résultats</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Bienvenue sur l'application de pronostics</h5>
            <p class="card-text">Pronostiquez tous les matchs de la Coupe du Monde 2026 et défiez vos amis !</p>
            <a href="login" class="btn btn-primary">🔑 Connexion</a>
            <a href="register" class="btn btn-secondary">📝 Inscription</a>
        </div>
    </div>
<?php endif; ?>
<hr>
<footer class="text-muted"><small>Open source MIT – <a href="https://github.com/Vikingrobert52-stack/worldcup2026-predictor">Dépôt GitHub</a></small></footer>
</body>
</html>