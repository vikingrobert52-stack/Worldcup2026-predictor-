<?php
class Prediction {
    static function save($pdo, $userId, $matchId, $goals1, $goals2) {
        $stmt = $pdo->prepare("INSERT INTO predictions (user_id, match_id, goals1, goals2) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE goals1=?, goals2=?");
        return $stmt->execute([$userId, $matchId, $goals1, $goals2, $goals1, $goals2]);
    }
    static function calculatePoints($pdo) {
        $matches = $pdo->query("SELECT * FROM matches WHERE goals1 IS NOT NULL")->fetchAll();
        foreach ($matches as $m) {
            $preds = $pdo->prepare("SELECT * FROM predictions WHERE match_id=?");
            $preds->execute([$m['id']]);
            while ($p = $preds->fetch()) {
                $pts = 0;
                if ($p['goals1'] == $m['goals1'] && $p['goals2'] == $m['goals2']) $pts = 3;
                elseif (($p['goals1'] - $p['goals2']) == ($m['goals1'] - $m['goals2'])) $pts = 1;
                $upd = $pdo->prepare("UPDATE predictions SET points_earned=? WHERE id=?");
                $upd->execute([$pts, $p['id']]);
                $sum = $pdo->prepare("SELECT SUM(points_earned) FROM predictions WHERE user_id=?");
                $sum->execute([$p['user_id']]);
                $total = $sum->fetchColumn();
                $pdo->prepare("UPDATE users SET points=? WHERE id=?")->execute([$total, $p['user_id']]);
            }
        }
    }
}