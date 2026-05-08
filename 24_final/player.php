<?php
require_once __DIR__ . "/config/config.php";
require_once __DIR__ . "/db/database.php";

$apiKey = $_GET['api_key'] ?? '';
if (empty($apiKey)) {
    die("Kein API-Key angegeben.");
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE api_key = ?");
$stmt->execute([$apiKey]);
$user = $stmt->fetch();
if (!$user) {
    die("Ungültiger API-Key.");
}

$stmt = $pdo->prepare("
    SELECT stations.*, genres.name AS genre_name
    FROM stations
    LEFT JOIN genres ON stations.genre_id = genres.id
    WHERE stations.user_id = ?
    ORDER BY stations.name
");
$stmt->execute([$user['id']]);
$stations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Radio Player</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #212529; color: white; padding: 20px; }
        .station-list { max-height: 420px; overflow-y: auto; }
        .station-item { 
            cursor: pointer; 
            transition: 0.2s; 
            background: #2c3034; 
            margin-bottom: 5px;
            border-left: 4px solid transparent;
        }
        .station-item:hover { background: #3a3f44; }
        .station-item.active {
            background: #0d6efd;
            border-left-color: #ffc107;
        }
        .station-item.active small {
            color: #ffc107 !important;
        }
        audio { width: 100%; margin-top: 20px; }
        .now-playing {
            margin-top: 15px;
            font-size: 0.9rem;
            color: #ffc107;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h3 class="mb-3">📻 Meine Sender</h3>
    <?php if (count($stations) === 0): ?>
        <p>Keine Radiostreams vorhanden.</p>
    <?php else: ?>
        <div class="station-list">
            <?php foreach ($stations as $index => $station): ?>
                <div class="station-item p-2 rounded" data-streamurl="<?= htmlspecialchars($station['stream_url']) ?>" data-name="<?= htmlspecialchars($station['name']) ?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= htmlspecialchars($station['name']) ?></strong>
                            <?php if ($station['genre_name']): ?>
                                <span class="badge bg-secondary ms-2"><?= htmlspecialchars($station['genre_name']) ?></span>
                            <?php endif; ?>
                        </div>
                        <small>Klicken zum Abspielen</small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <audio id="player" controls style="display: none;">
            <source src="" type="audio/mpeg">
        </audio>
        <div class="now-playing" id="nowPlaying"></div>
    <?php endif; ?>
</div>
<script>
    const player = document.getElementById('player');
    const items = document.querySelectorAll('.station-item');
    const nowPlayingDiv = document.getElementById('nowPlaying');
    
    function playStation(item) {
        // Entferne aktive Klasse von allen
        items.forEach(i => i.classList.remove('active'));
        // Füge aktive Klasse zum geklickten Item hinzu
        item.classList.add('active');
        
        const url = item.getAttribute('data-streamurl');
        const name = item.getAttribute('data-name');
        const source = player.querySelector('source');
        source.src = url;
        player.load();
        player.style.display = 'block';
        player.play();
        
        // Now playing Text anzeigen
        nowPlayingDiv.innerHTML = '🎵 Jetzt spielt: ' + name;
    }
    
    items.forEach(item => {
        item.addEventListener('click', () => playStation(item));
    });
    
    // Automatisch ersten Sender starten, falls vorhanden
    if (items.length > 0) {
        playStation(items[0]);
    }
</script>
</body>
</html>