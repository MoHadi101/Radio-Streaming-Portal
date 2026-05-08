<?php
require_once __DIR__ . "/config/config.php";
require_once __DIR__ . "/db/database.php";

header('Content-Type: application/json');

$apiKey = $_GET['api_key'] ?? '';
if (empty($apiKey)) {
    echo json_encode(['error' => 'No API key provided']);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE api_key = ?");
$stmt->execute([$apiKey]);
$user = $stmt->fetch();
if (!$user) {
    echo json_encode(['error' => 'Invalid API key']);
    exit;
}

$stmt = $pdo->prepare("SELECT id, name, stream_url, web_url, logo, genre_id FROM stations WHERE user_id = ?");
$stmt->execute([$user['id']]);
$stations = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($stations);