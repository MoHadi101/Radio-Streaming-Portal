<?php $pageTitle = 'About';?>
<?php require_once INCLUDES_PATH . "/partials/header.php" ?>

<main class="flex-grow-1">

    <!-- Header-Sektion der Seite -->
    <section class="bg-dark text-white py-5 mb-5 shadow">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-3 fw-bold mb-3">Hinter den <span class="text-primary">Reglern</span></h1>
                    <p class="lead opacity-75">Mehr als nur ein Stream – eine Leidenschaft für Klang und Atmosphäre.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-4">
        <div class="row g-5 align-items-center">
            
            <!-- Bild-Spalte -->
            <div class="col-lg-5">
                <div class="position-relative">
                    <!-- Ein schicker Rahmen-Effekt hinter dem Bild -->
                    <div class="position-absolute bg-primary rounded-4" style="top: 20px; left: 20px; width: 100%; height: 100%; z-index: -1; opacity: 0.2;"></div>
                    
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <img src="<?php echo IMG_URL ?>/11.jpg" 
                             class="img-fluid" 
                             alt="Über unser Radio"
                             style="min-height: 400px; object-fit: cover;">
                    </div>
                </div>
            </div>

            <!-- Text-Spalte -->
            <div class="col-lg-7">
                <h2 class="fw-bold mb-4">Meine Mission</h2>
                <p class="text-muted fs-5">
                    Alles begann mit der Idee, einen Ort zu schaffen, an dem Musik nicht nur im Hintergrund läuft, sondern ein Erlebnis schafft. Mein Radio-Streaming-Portal ist für alle, die das Besondere suchen – egal ob zum Entspannen, Arbeiten oder Feiern.
                </p>
                
                <div class="row mt-4">
                    <div class="col-sm-6 mb-3">
                        <div class="p-3 border-start border-primary border-4 bg-light">
                            <h5 class="fw-bold">24/7 Sound</h5>
                            <p class="small text-muted mb-0">Immer die passende Musik, egal zu welcher Uhrzeit.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="p-3 border-start border-primary border-4 bg-light">
                            <h5 class="fw-bold">Eigene Vibes</h5>
                            <p class="small text-muted mb-0">Mische dir deine Atmosphäre so, wie du sie brauchst.</p>
                        </div>
                    </div>
                </div>

                <hr class="my-4 opacity-25">

                <div class="d-flex align-items-center gap-3">
                    <div class="fw-bold text-dark italic">Viel Spaß beim Hören!</div>
                    <!-- Hier könntest du eine Social Media Verlinkung oder Signatur einbauen -->
                </div>
            </div>

        </div>
    </div>

</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php" ?>