<header>
    <nav class="navbar bg-dark border-bottom border-body navbar-expand-lg" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="index.php?site=home">
                Radio Streaming Portal
                <?php if (isLoggedIn()): ?>
                    <span class="badge bg-secondary ms-2">
                        <?= (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] === true) ? 'Admin' : 'User' ?>
                    </span>
                <?php endif; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?site=home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?site=services">Services</a>
                    </li>
                    
                    <?php if (isLoggedIn()): ?>
                        <!-- Nur für eingeloggte User -->
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?site=stations">Meine Stationen</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?site=create_station">Station erstellen</a>
                        </li>
                        <li class="nav-item">
    <a class="nav-link" href="index.php?site=generate_embed">Embed-Code</a>
</li>
                        <?php if (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] === true): ?>
                        <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
        Admin
    </a>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="index.php?site=create-genre">Genres verwalten</a></li>
        <li><a class="dropdown-item" href="index.php?site=admin_users">Benutzer verwalten</a></li>
    </ul>
</li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?site=logout">Logout</a>
                        </li>
                    <?php else: ?>
                        <!-- Für Gäste (nicht eingeloggt) -->
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?site=register">Register</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?site=login">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>