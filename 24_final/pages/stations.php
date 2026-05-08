<?php
$pageTitle = 'Stationen';
require_once INCLUDES_PATH . "/partials/header.php";
requireLogin();

$userId = $_SESSION['user_id'];

// Nur Stationen des aktuellen Users (auch Admin sieht nur seine eigenen)
$stmt = $pdo->prepare("
    SELECT stations.*, genres.name AS genre_name
    FROM stations
    LEFT JOIN genres ON stations.genre_id = genres.id
    WHERE stations.user_id = ?
    ORDER BY stations.id DESC
");
$stmt->execute([$userId]);
$stations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container py-4">

<h1 class="mb-4 text-white">Meine Stationen</h1>
<?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">Station wurde erfolgreich aktualisiert!</div>
<?php endif; ?>

<style>
audio {
    width: 200px;
    height: 30px;
    background-color: #212529;
    filter: invert(1) brightness(1.2);
    border-radius: 4px;
}
.btn-warning {
    background-color: #f8f9fa;
    color: #212529;
    border: 1px solid #ced4da;
}
</style>

<table class="table table-dark table-hover align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Logo</th>
            <th>Name</th>
            <th>Genre</th>
            <th>Stream</th>
            <th>Web</th>
            <th>Aktionen</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stations as $station): ?>
        <tr>
            <td><?= $station['id'] ?></td>
            <td>
                <?php if (!empty($station['logo'])): ?>
                    <img src="uploads/<?= $station['logo'] ?>" 
                         width="60" 
                         height="40"
                         style="object-fit: cover; border-radius: 5px;">
                <?php else: ?>
                    <span class="text-muted">kein Logo</span>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($station['name']) ?></td>
            <td><?= htmlspecialchars($station['genre_name']) ?></td>
            <td>
                <audio controls>
                    <source src="<?= htmlspecialchars($station['stream_url']) ?>" type="audio/mpeg">
                </audio>
            </td>
            <td>
                <?php if (!empty($station['web_url'])): ?>
                    <a href="<?= htmlspecialchars($station['web_url']) ?>" target="_blank" style="color:#dee2e6;">Website</a>
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="index.php?site=edit-station&id=<?= $station['id'] ?>" 
                   class="btn btn-sm btn-warning">Bearbeiten</a>
                <a href="index.php?site=delete-station&id=<?= $station['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Wirklich löschen?')">Löschen</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php"; ?>