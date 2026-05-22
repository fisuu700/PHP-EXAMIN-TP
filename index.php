<?php
require_once 'header.php';
?>

<style>
    .hero-title {
        font-size: clamp(2.5rem, 6vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }

    .search-card {
        background: white;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.05);
        margin-top: -50px;
        position: relative;
        z-index: 10;
    }

    .feature-card {
        border: none;
        border-radius: 20px;
        background: white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        padding: 2rem;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .icon-box {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1.5rem;
    }

    .bg-soft-primary { background-color: rgba(99, 102, 241, 0.1); color: #6366f1; }
    .bg-soft-secondary { background-color: rgba(236, 72, 153, 0.1); color: #ec4899; }
    .bg-soft-info { background-color: rgba(6, 182, 212, 0.1); color: #06b6d4; }
</style>

<div class="hero-section text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h1 class="hero-title">
                    Voyagez ensemble, <br>
                    <span class="text-primary">dépensez moins.</span>
                </h1>
                <p class="lead text-muted mb-5">
                    Rejoignez la plus grande communauté de covoiturage. <br class="d-none d-md-block"> 
                    Trouvez des trajets abordables et sécurisés partout en France.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="search-card">
                <form action="search.php" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-uppercase text-muted">De</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" name="departure" class="form-control bg-light border-0 py-2" placeholder="Ville de départ" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-uppercase text-muted">À</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-pin-map"></i></span>
                            <input type="text" name="destination" class="form-control bg-light border-0 py-2" placeholder="Destination" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Quand</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-calendar-event"></i></span>
                            <input type="date" name="date" class="form-control bg-light border-0 py-2" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-gradient w-100 py-2" style="height: 44px;">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<section class="container py-5 mt-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Pourquoi choisir Covoit'Express ?</h2>
        <p class="text-muted">Une expérience de voyage réinventée pour vous.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card text-center h-100">
                <div class="icon-box bg-soft-primary">
                    <i class="bi bi-piggy-bank"></i>
                </div>
                <h4 class="fw-bold">Économique</h4>
                <p class="text-muted mb-0">Partagez les frais de route et réalisez des économies significatives sur tous vos trajets.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card text-center h-100">
                <div class="icon-box bg-soft-secondary">
                    <i class="bi bi-tree"></i>
                </div>
                <h4 class="fw-bold">Écologique</h4>
                <p class="text-muted mb-0">Réduisez votre empreinte carbone en optimisant l'occupation des véhicules en circulation.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card text-center h-100">
                <div class="icon-box bg-soft-info">
                    <i class="bi bi-people"></i>
                </div>
                <h4 class="fw-bold">Convivial</h4>
                <p class="text-muted mb-0">Faites de nouvelles rencontres et voyagez dans une ambiance chaleureuse et sécurisée.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>

