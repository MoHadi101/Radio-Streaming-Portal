<?php
require_once INCLUDES_PATH . "/partials/header.php";

// 1. ID aus der URL holen und prüfen
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Ungültige ID.");
}

// 2. Optional: Logo-Datei vor dem Löschen finden, damit sie vom Server gelöscht wird
$stmt = $pdo->prepare("SELECT logo FROM stations WHERE id = ?");
$stmt->execute([$id]);
$station = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$station) {
    die("Station nicht gefunden.");
}

// 3. Logo-Datei vom Server löschen (falls vorhanden)
if (!empty($station['logo'])) {
    $logoPath = __DIR__ . "/../../uploads/" . $station['logo']; // Passe den Pfad an deine Struktur an!
    if (file_exists($logoPath)) {
        unlink($logoPath);
    }
}

// 4. Station aus der Datenbank löschen
$stmt = $pdo->prepare("DELETE FROM stations WHERE id = ?");
$stmt->execute([$id]);

// 5. Zurück zur Liste leiten
header("Location: index.php?site=stations");
exit;
?>