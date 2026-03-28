<?php
// index.php - Page d'accueil
$page_title = "Accueil";
include 'includes/header.php';
?>

<section id="home" class="page-content active">
    <div class="hero-section">
        <div class="hero-text">
            <h5><i class="fas fa-map-marker-alt"></i> EXPLORE LE CŒUR DE L'AFRIQUE</h5>
            <h1>Découvrez la <br><span style="color: var(--accent);">Majestueuse RDC</span></h1>
            <p>Plongez au cœur d'une terre d'opportunités, où la nature sauvage rencontre une culture vibrante et une biodiversité unique au monde.</p>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="pages/destinations.php" class="btn-cta"><i class="fas fa-compass"></i> Explorer maintenant</a>
                <a href="pages/reservation.php" class="btn-cta btn-outline"><i class="fas fa-video"></i> Voir la vidéo</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="images/slider/congo-hero.jpg" alt="Congo Landscape">
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">+50</div>
            <div class="stat-label">Destinations exclusives</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">+1000</div>
            <div class="stat-label">Voyageurs satisfaits</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">+200</div>
            <div class="stat-label">Activités proposées</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">+15</div>
            <div class="stat-label">Parcs nationaux</div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>