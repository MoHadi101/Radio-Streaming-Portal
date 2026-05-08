<?php
//ist in der Session ein User gespeichert
//ist ein User eingeloggt
function isLoggedIn()
{
    return isset($_SESSION['email']);
}

//wenn kein User eingeloggt ist, weiterleiten auf login.php
//in jeder seite, die geschützt werden soll, requireLogin() aufrufen
function requireLogin()
{
    if (!isLoggedIn()) {
        header("Location: index.php?site=login");
        exit;
    }
}

function login(string $email, string $pass, PDO $pdo): bool
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $dbUser = $stmt->fetch();

    if ($dbUser && password_verify($pass, $dbUser['password'])) {
        $_SESSION['isAdmin'] = ($dbUser['is_admin'] == 1); // true oder false
        $_SESSION['email'] = $dbUser['email'];
        $_SESSION['user_id'] = $dbUser['id'];
        return true;
    }

    return false;
}
// Gibt API-Key für User zurück (erzeugt neuen, falls nicht vorhanden)
function getOrCreateApiKey(PDO $pdo, int $userId): string {
    $stmt = $pdo->prepare("SELECT api_key FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    if ($row && $row['api_key']) {
        return $row['api_key'];
    }
    $newKey = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare("UPDATE users SET api_key = ? WHERE id = ?");
    $stmt->execute([$newKey, $userId]);
    return $newKey;
}