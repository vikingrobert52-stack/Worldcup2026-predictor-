<?php
class User {
    static function register($pdo, $username, $password, $email) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (?,?,?)");
        return $stmt->execute([$username, $hash, $email]);
    }
    static function login($pdo, $username, $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            return true;
        }
        return false;
    }
    static function getLeaderboard($pdo) {
        return $pdo->query("SELECT username, points FROM users ORDER BY points DESC")->fetchAll();
    }
}