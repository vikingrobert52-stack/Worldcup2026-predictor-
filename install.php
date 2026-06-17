<?php
require_once 'config.php';
require_once 'services/Simulator.php';
if (!empty($pdo->query("SELECT 1 FROM matches LIMIT 1")->fetch())) {
    die('✅ Matchs déjà installés. <a href="dashboard">Accéder au site</a>');
}
$sim = new Simulator();
$all = $sim->getAllMatches();
$stmt = $pdo->prepare("INSERT INTO matches (team1, team2, stage, match_date, group_name) VALUES (?,?,?,?,?)");
$date = '2026-06-11 00:00:00';
foreach ($all as $m) {
    $stmt->execute([$m['team1'], $m['team2'], $m['stage'], $date, $m['group'] ?? null]);
}
echo '<h2>✅ Installation réussie</h2><p>' . count($all) . ' matchs ajoutés.</p><a href="dashboard">🏠 Accéder à l\'application</a>';