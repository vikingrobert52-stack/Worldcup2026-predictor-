<?php
require_once '../config.php';
require_once '../models/Prediction.php';
if(($_SESSION['user']['role'] ?? '') !== 'admin') die('⛔ Accès refusé.');
$id = $_POST['match_id'] ?? null;
$g1 = $_POST['goals1'] ?? null;
$g2 = $_POST['goals2'] ?? null;
if($id && $g1!==null && $g2!==null) {
    $stmt = $pdo->prepare("UPDATE matches SET goals1=?, goals2=? WHERE id=?");
    $stmt->execute([$g1, $g2, $id]);
    Prediction::calculatePoints($pdo);
}
header('Location: ../admin');
exit;