<?php $pageTitle = 'Home';?>
<?php require_once INCLUDES_PATH . "/partials/header.php" ?>

<main class="flex-grow-1 bg-light d-flex align-items-center">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            
            <!-- Linke Seite: Der Text -->
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold text-dark mb-3">
                    Willkommen bei deinem <span class="text-primary">Radio-Vibe</span>
                </h1>
                <p class="lead fs-4 text-secondary mb-4">
                    Herzlich willkommen auf dem Radio-Streaming-Portal! Tauch ab in den Sound, 
                    genieß die beste Musik oder erschaff dir einfach deine ganz eigene Atmosphäre. 
                </p>
              
            </div>

            <!-- Rechte Seite: Das Bild als elegante Card -->
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    <img src="<?php echo IMG_URL ?>/11.jpg" 
                         class="img-fluid" 
                         alt="Radio Atmosphere"
                         style="min-height: 300px; object-fit: cover;">
                </div>
            </div>

        </div>
    </div>
</main>

<?php require_once INCLUDES_PATH . "/partials/footer.php" ?>