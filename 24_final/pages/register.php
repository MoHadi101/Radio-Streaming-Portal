<?php
$pageTitle = 'Register';
require_once INCLUDES_PATH . "/partials/header.php";

$message = [];

// Prüfe ob das Formular abgeschickt wurde UND die Felder existieren
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['pass'])) {
    $email = $_POST['email'];
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    
        try {
        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->execute([$email, $pass]);
        $userId = $pdo->lastInsertId();
        $apiKey = bin2hex(random_bytes(32));
        $stmt = $pdo->prepare("UPDATE users SET api_key = ? WHERE id = ?");
        $stmt->execute([$apiKey, $userId]);
        // Weiterleitung zur Login-Seite
        header("Location: index.php?site=login&registered=1");
        exit;
    } catch (PDOException $e) {
        // Prüfe auf Duplicate Entry (1062)
        if ($e->errorInfo[1] == 1062) {
            $message['error'] = "Diese Email ist bereits registriert!";
        } else {
            $message['error'] = "Fehler bei der Registrierung. Bitte versuchen Sie es später erneut.";
            error_log($e->getMessage());
        }
    }
}
?>

<main class="flex-grow-1">
    <div class="container py-4">
        <h1>Registrieren</h1>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($message['error']); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php?site=register">
            <div class="row">
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input class="form-control" type="email" id="email" name="email" placeholder="Email" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label for="pass" class="form-label">Password</label>
                    <input class="form-control" type="password" id="pass" name="pass" placeholder="Password" required>
                </div>
            </div>
            <div class="col-12 mt-3">
                <button class="btn btn-primary" type="submit">Register</button>
            </div>
        </form>
    </div>
</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php"; ?>