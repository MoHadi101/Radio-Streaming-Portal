<?php
require_once INCLUDES_PATH . "/partials/header.php";

$message = [];

// Neues Genre hinzufügen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['genre']) && !isset($_POST['update_id'])) {
    $genre = trim($_POST['genre']);
    
    if (empty($genre)) {
        $message['error'] = "Bitte geben Sie ein Genre ein.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO genres (name) VALUES (?)");
            $stmt->execute([$genre]);
            $message['success'] = "Genre '" . htmlspecialchars($genre) . "' wurde angelegt!";
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $message['error'] = "Genre '" . htmlspecialchars($genre) . "' existiert bereits!";
            } else {
                $message['error'] = "Fehler beim Anlegen des Genres.";
            }
        }
    }
}

// Alle Genres anzeigen
$genres = $pdo->query("SELECT * FROM genres ORDER BY name ASC")->fetchAll();

// Bearbeiten laden
$editGenre = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM genres WHERE id = ?");
    $stmt->execute([$editId]);
    $editGenre = $stmt->fetch();
}

// Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $id = (int)$_POST['update_id'];
    $name = trim($_POST['name']);
    
    if (!empty($name)) {
        $stmt = $pdo->prepare("UPDATE genres SET name = ? WHERE id = ?");
        $stmt->execute([$name, $id]);
    }
    
    header("Location: index.php?site=create-genre&updated=1");
    exit;
}

// Löschen
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM genres WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header("Location: index.php?site=create-genre&deleted=1");
    exit;
}
?>

<main class="flex-grow-1">
    <div class="container py-4">
        <h1>Genre-Verwaltung</h1>
        
        <!-- Meldungen -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo isset($message['error']) ? 'danger' : 'success'; ?>">
                <?php echo htmlspecialchars($message['error'] ?? $message['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success">Genre wurde erfolgreich aktualisiert!</div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success">Genre wurde gelöscht!</div>
        <?php endif; ?>
        
        <!-- BEARBEITEN FORMULAR (wird nur angezeigt wenn edit in URL ist) -->
        <?php if ($editGenre): ?>
        <div class="card mb-4 border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Genre bearbeiten</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="update_id" value="<?php echo (int)$editGenre['id']; ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <input class="form-control" type="text" name="name" 
                                   value="<?php echo htmlspecialchars($editGenre['name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-success" type="submit">Speichern</button>
                            <a href="index.php?site=create-genre" class="btn btn-secondary">Abbrechen</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php else: ?>
        
        <!-- NEUES GENRE FORMULAR (wird nur angezeigt wenn NICHT bearbeitet wird) -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Neues Genre hinzufügen</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <input class="form-control" type="text" name="genre" 
                                   placeholder="z.B. Rock, Pop, Jazz" required>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-primary" type="submit">Hinzufügen</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Alle Genres anzeigen -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Vorhandene Genres (<?php echo count($genres); ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (count($genres) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr><th>Name</th><th>Aktionen</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($genres as $genre): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($genre['name']); ?></td>
                                <td>
                                    <a href="?site=create-genre&edit=<?php echo (int)$genre['id']; ?>" class="btn btn-sm btn-warning">Bearbeiten</a>
                                    <a href="?site=create-genre&delete=<?php echo (int)$genre['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Löschen?')">Löschen</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Keine Genres vorhanden.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php"; ?>