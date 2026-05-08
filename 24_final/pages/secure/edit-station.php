<?php
require_once INCLUDES_PATH . "/partials/header.php";

// 1. ID holen und prüfen
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Ungültige ID.");
}

// 2. Station aus DB laden
$stmt = $pdo->prepare("SELECT * FROM stations WHERE id = ?");
$stmt->execute([$id]);
$station = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$station) {
    die("Station nicht gefunden.");
}

// 3. Alle Genres für das Dropdown laden
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// 4. Formular abgeschickt?
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $stream_url = trim($_POST['stream_url'] ?? '');
    $web_url = trim($_POST['web_url'] ?? '');
    $genre_id = (int)($_POST['genre_id'] ?? 0);
    
    // Validierung
    if (empty($name) || empty($stream_url)) {
        $error = "Name und Stream-URL sind Pflichtfelder.";
    } else {
        // Logo-Upload prüfen
        $logo = $station['logo']; // Altes Logo behalten als Standard
        
        if (!empty($_FILES['logo']['name'])) {
            $uploadDir = UPLOAD_PATH; // Passe an deine Struktur an!
            $fileName = time() . '_' . basename($_FILES['logo']['name']);
            $targetFile = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetFile)) {
                // Altes Logo löschen
                if (!empty($station['logo'])) {
                    $oldLogo = $uploadDir . $station['logo'];
                    if (file_exists($oldLogo)) {
                        unlink($oldLogo);
                    }
                }
                $logo = $fileName;
            }
        }
        
        // In DB aktualisieren
        $stmt = $pdo->prepare("
            UPDATE stations 
            SET name = ?, stream_url = ?, web_url = ?, genre_id = ?, logo = ? 
            WHERE id = ?
        ");
        $stmt->execute([$name, $stream_url, $web_url, $genre_id, $logo, $id]);
        
        // Direkt zurück zur Liste mit Erfolgsmeldung
        header("Location: index.php?site=stations&updated=1");
        exit;
    }
}
?>

<main class="container py-4">
    <h1 class="mb-4 text-white">Station bearbeiten</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <!-- WICHTIG: text-white entfernt! Sonst sind Labels unsichtbar -->
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label"><strong>Name *</strong></label>
            <input type="text" name="name" class="form-control" 
                   value="<?= htmlspecialchars($station['name']) ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><strong>Stream-URL *</strong></label>
            <input type="url" name="stream_url" class="form-control" 
                   value="<?= htmlspecialchars($station['stream_url']) ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><strong>Website-URL</strong></label>
            <input type="url" name="web_url" class="form-control" 
                   value="<?= htmlspecialchars($station['web_url'] ?? '') ?>">
        </div>
        
        <div class="mb-3">
            <label class="form-label"><strong>Genre</strong></label>
            <select name="genre_id" class="form-select">
                <option value="">-- Kein Genre --</option>
                <?php foreach ($genres as $genre): ?>
                    <option value="<?= $genre['id'] ?>" 
                        <?= ($genre['id'] == $station['genre_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($genre['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><strong>Aktuelles Logo</strong></label><br>
            <?php if (!empty($station['logo'])): ?>
                <img src="uploads/<?= $station['logo'] ?>" width="100" class="mb-2 rounded">
            <?php else: ?>
                <span class="text-muted">Kein Logo vorhanden</span>
            <?php endif; ?>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><strong>Neues Logo hochladen (optional)</strong></label>
            <input type="file" name="logo" class="form-control" accept="image/*">
        </div>
        
        <button type="submit" class="btn btn-success">Speichern</button>
        <a href="index.php?site=stations" class="btn btn-secondary">Abbrechen</a>
    </form>
</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php"; ?>