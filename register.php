<?php
require_once 'config.php';
require_once 'models/User.php';
$error = '';
if($_SERVER['REQUEST_METHOD']=='POST') {
    if(User::register($pdo, $_POST['username'], $_POST['password'], $_POST['email'])) {
        header('Location: login'); exit;
    } else $error = "Erreur lors de l'inscription (nom d'utilisateur peut-être déjà pris)";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inscription</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>📝 Inscription</h2>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="post">
    <div class="mb-3"><input name="username" placeholder="Nom d'utilisateur" class="form-control" required></div>
    <div class="mb-3"><input name="email" type="email" placeholder="Email" class="form-control" required></div>
    <div class="mb-3"><input type="password" name="password" placeholder="Mot de passe" class="form-control" required minlength="4"></div>
    <button type="submit" class="btn btn-primary">S'inscrire</button>
    <a href="login" class="btn btn-link">Déjà un compte ?</a>
</form>
</body>
</html>