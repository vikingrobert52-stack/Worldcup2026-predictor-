<?php
class MatchModel {
    static function getUpcoming($pdo) {
        return $pdo->query("SELECT * FROM matches WHERE goals1 IS NULL ORDER BY match_date")->fetchAll();
    }
    static function getAll($pdo) {
        return $pdo->query("SELECT * FROM matches ORDER BY match_date, group_name")->fetchAll();
    }
}