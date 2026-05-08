<?php
$pageTitle = 'Services';
require_once INCLUDES_PATH . "/partials/header.php";
include INCLUDES_PATH . "/components/bs_components.php";

// --- Dynamische Daten für Accordion 2: Genres mit Streams ---
$genresWithStreams = [];

$genres = $pdo->query("SELECT id, name FROM genres ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

foreach ($genres as $genre) {
    $stmt = $pdo->prepare("
        SELECT stations.name, stations.stream_url, stations.logo
        FROM stations
        WHERE stations.genre_id = ?
        ORDER BY stations.name
    ");
    $stmt->execute([$genre['id']]);
    $streams = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($streams) > 0) {
        $bodyHtml = '<div class="list-group">';
        foreach ($streams as $stream) {
            $bodyHtml .= '<div class="list-group-item bg-dark text-white d-flex justify-content-between align-items-center">';
            $bodyHtml .= '<div>';
            if (!empty($stream['logo'])) {
                $bodyHtml .= '<img src="uploads/' . htmlspecialchars($stream['logo']) . '" width="40" height="40" class="me-2 rounded" style="object-fit: cover;">';
            }
            $bodyHtml .= '<strong>' . htmlspecialchars($stream['name']) . '</strong>';
            $bodyHtml .= '</div>';
            $bodyHtml .= '<audio controls style="width: 200px;">';
            $bodyHtml .= '<source src="' . htmlspecialchars($stream['stream_url']) . '" type="audio/mpeg">';
            $bodyHtml .= '</audio>';
            $bodyHtml .= '</div>';
        }
        $bodyHtml .= '</div>';

        $genresWithStreams[] = [
            'show' => false,
            'title' => htmlspecialchars($genre['name']),
            'body' => $bodyHtml   // HTML-Code wird im Accordion ausgegeben
        ];
    }
}
?>

<main class="flex-grow-1 bg-light">
    <!-- Header Sektion -->
    <div class="py-5 mb-5 text-white shadow-lg" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?php echo IMG_URL ?>/12.jpg') center/cover no-repeat;">
        <div class="container py-4">
            <h1 class="display-4 fw-bold">Unsere <span class="text-primary">Services</span></h1>
            <p class="lead fs-4 opacity-75">Professionelles Streaming, individuelles Sound-Design und erstklassige Atmosphäre.</p>
        </div>
    </div>

    <div class="container py-4">
        <div class="row g-5">
            <!-- Linke Spalte: FAQ Accordion (statisch) -->
            <div class="col-lg-8">
                <div class="mb-4">
                    <h2 class="h3 fw-bold mb-3 border-start border-primary border-4 ps-3">Häufige Fragen & Details</h2>
                    <p class="text-muted">Hier findest du alles Wissenswerte zu unserem Streaming-Portal.</p>
                </div>
                <div class="shadow-sm bg-white rounded-3 p-2">
                    <?php 
                    // Statische FAQ-Daten (aus dummy.php)
                    $accordionFaq = [
                        [
                            'show' => false,
                            'title' => 'Was kostet die Nutzung des Portals?',
                            'body' => 'Die Grundnutzung, um Musik zu hören, ist für alle Besucher vollkommen kostenlos.'
                        ],
                        [
                            'show' => false,
                            'title' => 'Kann ich hier selbst kreativ werden und eigene Sendungen planen?',
                            'body' => 'Na klar! Du hast die volle Freiheit: Erstelle eigene Genres oder bastel an deinen Shows – du kannst alles jederzeit ganz entspannt bearbeiten.'
                        ],
                        [
                            'show' => false,
                            'title' => 'Was ist das Besondere an diesem Radio?',
                            'body' => 'Bei uns gibt es nicht nur Musik, sondern "Vibes". Du kannst dir mit unseren Sound-Reglern deine ganz eigene Wohlfühl-Atmosphäre zusammenmischen.'
                        ]
                    ];
                    echo accordion($accordionFaq);
                    ?>
                </div>
            </div>

            <!-- Rechte Spalte: Kontakt-Box -->
            <div class="col-lg-4">
    <div class="card border-0 shadow-lg rounded-4 bg-primary text-white p-4 h-100">
        <h3 class="h4 fw-bold mb-3">Connect with me</h3>
        <p class="mb-4">Folge mir auf meinen sozialen Netzwerken oder schreib mir eine E‑Mail.</p>
        <div class="list-group list-group-flush bg-transparent">
            <a href="https://github.com/MoHadi101" target="_blank" class="list-group-item list-group-item-action bg-transparent text-white border-light d-flex align-items-center gap-3">
                <i class="bi bi-github fs-4"></i> GitHub
            </a>
            <a href="https://www.linkedin.com/in/mohamad-al-hade-9b3790292/" target="_blank" class="list-group-item list-group-item-action bg-transparent text-white border-light d-flex align-items-center gap-3">
                <i class="bi bi-linkedin fs-4"></i> LinkedIn
            </a>
            <a href="https://mohamadalhadeportfolio.netlify.app/" target="_blank" class="list-group-item list-group-item-action bg-transparent text-white border-light d-flex align-items-center gap-3">
                <i class="bi bi-briefcase fs-4"></i> Portfolio
            </a>
            <a href="mailto:mohamad.alhadee@hotmail.com" class="list-group-item list-group-item-action bg-transparent text-white border-light d-flex align-items-center gap-3">
                <i class="bi bi-envelope fs-4"></i> E-Mail
            </a>
        </div>
    </div>
</div>
        </div>

        <!-- Zweites Accordion: Genres & Streams (dynamisch aus DB) -->
      <?php if (!empty($genresWithStreams)): ?>
<div class="row mt-5">
    <div class="col-12">
        <div class="d-flex align-items-center gap-3 mb-3">
            <h2 class="h3 fw-bold border-start border-primary border-4 ps-3 mb-0">Genres & Radiostreams</h2>
            <span class="badge bg-success fs-6"><i class="bi bi-database"></i> Live</span>
            
        </div>
        <p class="text-muted mt-2"><i class="bi bi-info-circle"></i> Diese Genres und Radiostreams werden automatisch aus unserer Datenbank geladen – neue Einträge erscheinen sofort hier.</p>
        <div class="shadow-sm bg-white rounded-3 p-2">
            <?= accordion($genresWithStreams) ?>
        </div>
    </div>
</div>
<?php endif; ?>
    </div>
</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php"; ?>