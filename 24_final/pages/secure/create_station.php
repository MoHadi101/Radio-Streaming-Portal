<?php
require_once INCLUDES_PATH . "/partials/header.php";

$message = [];

/**
 * Genres laden
 */
$stmt_genres = $pdo->query("SELECT * FROM genres");
$genres = $stmt_genres->fetchAll(PDO::FETCH_ASSOC);

/**
 * Station speichern
 */
if ($_SERVER["REQUEST_METHOD"] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $genre_id = (int)($_POST['genre_id'] ?? 0);
    $stream_url = trim($_POST['stream_url'] ?? '');
    $web_url = trim($_POST['web_url'] ?? '');
    $user_id = $_SESSION['user_id'];
    // $user_id = $_SESSION['user']['id'] ?? 1;
    
    // Pflichtfelder prüfen
    if (empty($name) || empty($genre_id) || empty($stream_url)) {
        $message['error'] = "Bitte alle Pflichtfelder ausfüllen!";
    } else {
        
        $logo = '';
        $uploadError = false;

        /**
         * LOGO UPLOAD - Nur JPG, JPEG, PNG erlaubt
         */
        if (!empty($_FILES['image']['name'])) {
            $fileName = $_FILES['image']['name'];
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileError = $_FILES['image']['error'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png'];

            if (in_array($fileExtension, $allowedExtensions)) {
                if ($fileError === 0) {
                    $newFileName = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
                    $uploadPath = UPLOAD_PATH . $newFileName;

                    // Ordner automatisch erstellen, falls nicht vorhanden
                    if (!is_dir(UPLOAD_PATH)) {
                        mkdir(UPLOAD_PATH, 0755, true);
                    }

                    if (move_uploaded_file($fileTmpPath, $uploadPath)) {
                        $logo = $newFileName;
                    } else {
                        $message['error'] = "Fehler beim Speichern des Bildes.";
                        $uploadError = true;
                    }
                } else {
                    $message['error'] = "Fehler beim Upload (Code: $fileError).";
                    $uploadError = true;
                }
            } else {
                $message['error'] = "Nur JPG, JPEG und PNG sind erlaubt! Keine PDFs oder andere Dateien.";
                $uploadError = true;
            }
        }

        // Nur speichern, wenn kein Upload-Fehler aufgetreten ist
        if (!$uploadError) {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO stations 
                    (name, genre_id, stream_url, web_url, logo, user_id)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $name,
                    $genre_id,
                    $stream_url,
                    $web_url,
                    $logo,
                    $user_id
                ]);

                // Weiterleitung zur Stationen-Liste mit Erfolgsmeldung
                header("Location: index.php?site=stations&success=1");
                exit;

            } catch (PDOException $e) {
                $message['error'] = "DB Fehler: " . $e->getMessage();
            }
        }
    }
}
?>

<main class="flex-grow-1">
<div class="container py-4">

<h1 class="mb-3">Station hinzufügen</h1>

<!-- Meldung -->
<?php if (!empty($message)): ?>
    <div class="alert alert-<?=
        isset($message['error']) ? 'danger' : 'success'
    ?>">
        <?= htmlspecialchars($message['error'] ?? $message['success']) ?>
    </div>
<?php endif; ?>

<!-- Wenn keine Genres -->
<?php if (empty($genres)): ?>

    <div class="alert alert-warning">
        Kein Genre verfügbar. Bitte zuerst ein
        <a href="index.php?site=create-genre">Genre</a>
        hinzufügen.
    </div>

<?php else: ?>

<!-- FORM -->
<form method="post" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Genre</label>
        <select name="genre_id" class="form-select">
            <?php foreach ($genres as $genre): ?>
                <option value="<?= $genre['id'] ?>">
                    <?= htmlspecialchars($genre['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Stream URL</label>
        <input type="text" name="stream_url" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Web URL</label>
        <input type="text" name="web_url" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Logo</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button type="submit" class="btn btn-secondary">
        Speichern
    </button>

</form>

<?php endif; ?>

</div>
</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php"; ?>