<?php
require_once INCLUDES_PATH . "/partials/header.php";
requireLogin();

// Holt oder erzeugt API-Key für den aktuellen User
$apiKey = getOrCreateApiKey($pdo, $_SESSION['user_id']);

// Wenn Benutzer einen neuen Key anfordert
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['regenerate'])) {
    $newKey = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare("UPDATE users SET api_key = ? WHERE id = ?");
    $stmt->execute([$newKey, $_SESSION['user_id']]);
    $apiKey = $newKey;
    header("Location: index.php?site=generate_embed");
    exit;
}

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$embedCode = '<iframe src="http://' . $_SERVER['HTTP_HOST'] . $baseUrl . '/player.php?api_key=' . urlencode($apiKey) . '" width="500" height="500" frameborder="0"></iframe>';
?>

<main class="container py-4">
    <h1>Embed-Code für deine Radiostreams</h1>
    <div class="card mb-4">
        <div class="card-header">Dein API-Key</div>
        <div class="card-body">
            <code><?= htmlspecialchars($apiKey) ?></code>
            <form method="post" class="mt-2">
                <button type="submit" name="regenerate" class="btn btn-warning" onclick="return confirm('Neuen Key erzeugen? Alter Code wird ungültig!')">Neuen Key generieren</button>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-header">Embed-Code (in fremde Webseite einfügen)</div>
        <div class="card-body">
            <textarea rows="3" class="form-control font-monospace" readonly><?= htmlspecialchars($embedCode) ?></textarea>
            <p class="mt-3">Kopiere diesen Code in deine Webseite – dort erscheint dann ein Player mit allen deinen Radiostreams.</p>
        </div>
    </div>
</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php"; ?>