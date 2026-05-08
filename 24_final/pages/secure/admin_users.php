<?php
require_once INCLUDES_PATH . "/partials/header.php";
requireLogin();

// Nur Admin
if (!isset($_SESSION['isAdmin']) || $_SESSION['isAdmin'] !== true) {
    die("Zugriff verweigert.");
}

// Alle User holen
$users = $pdo->query("SELECT id, email FROM users ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

// Für jeden User die Stationen mit Genre-Namen laden
$userStations = [];
foreach ($users as $user) {
    $stmt = $pdo->prepare("
        SELECT stations.*, genres.name AS genre_name
        FROM stations
        LEFT JOIN genres ON stations.genre_id = genres.id
        WHERE stations.user_id = ?
        ORDER BY stations.id
    ");
    $stmt->execute([$user['id']]);
    $userStations[$user['id']] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<main class="container py-4">
    <h1>Benutzerverwaltung</h1>
    <p>Übersicht aller registrierten Benutzer und ihrer Radiostreams.</p>

    <?php foreach ($users as $user): ?>
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <strong>Email: </strong><?= htmlspecialchars($user['email']) ?>
            </div>
            <div class="card-body">
                <?php if (count($userStations[$user['id']]) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Logo</th>
                                    <th>Name</th>
                                    <th>Genre</th>
                                    <th>Stream Player</th>
                                    <th>Webseite</th>
                                    <th>Aktionen</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($userStations[$user['id']] as $station): ?>
                                <tr>
                                    <td><?= $station['id'] ?></td>
                                    <td>
                                        <?php if (!empty($station['logo'])): ?>
                                            <img src="uploads/<?= htmlspecialchars($station['logo']) ?>" 
                                                 width="50" height="50" 
                                                 style="object-fit: cover; border-radius: 5px;">
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                     </td>
                                    <td><?= htmlspecialchars($station['name']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($station['genre_name'] ?? 'Kein Genre') ?>
                                     </td>
                                    <td>
                                        <audio controls style="width: 200px; height: 35px;">
                                            <source src="<?= htmlspecialchars($station['stream_url']) ?>" type="audio/mpeg">
                                            Dein Browser unterstützt keinen Audio-Player.
                                        </audio>
                                     </td>
                                    <td>
                                        <?php if (!empty($station['web_url'])): ?>
                                            <a href="<?= htmlspecialchars($station['web_url']) ?>">Besuchen</a>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                     </td>
                                    <td>
                                        <a href="index.php?site=edit-station&id=<?= $station['id'] ?>" 
                                           class="btn btn-sm btn-warning">Bearbeiten</a>
                                        <a href="index.php?site=delete-station&id=<?= $station['id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Station wirklich löschen?')">Löschen</a>
                                     </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Dieser Benutzer hat noch keine Radiostreams erstellt.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php"; ?>