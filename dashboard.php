<?php
require_once 'db.php';
require_once 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get offered trips
$stmt = $pdo->prepare("SELECT COUNT(*) FROM trips WHERE user_id = ?");
$stmt->execute([$user_id]);
$offered_count = $stmt->fetchColumn();

// Get bookings
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$stmt->execute([$user_id]);
$bookings_count = $stmt->fetchColumn();
?>

<div class="container">
    <h1 class="mb-4">Bonjour, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋</h1>
    
    <div class="card-grid">
        <div class="card">
            <h3>Mes Trajets Proposés</h3>
            <p style="font-size: 2rem; font-weight: 800; margin: 1rem 0; color: var(--primary);"><?php echo $offered_count; ?></p>
            <a href="my_trips.php" class="btn btn-outline" style="width: 100%; text-align: center;">Gérer mes trajets</a>
        </div>
        <div class="card">
            <h3>Mes Réservations</h3>
            <p style="font-size: 2rem; font-weight: 800; margin: 1rem 0; color: var(--secondary);"><?php echo $bookings_count; ?></p>
            <a href="my_bookings.php" class="btn btn-outline" style="width: 100%; text-align: center;">Voir mes réservations</a>
        </div>
        <div class="card" style="background: linear-gradient(135deg, var(--primary), var(--accent)); color: white;">
            <h3>Prêt à partir ?</h3>
            <p style="margin: 1rem 0; opacity: 0.9;">Partagez votre prochain trajet et économisez sur vos frais de transport.</p>
            <a href="add_trip.php" class="btn" style="background: white; color: var(--primary); width: 100%; text-align: center;">Proposer un trajet</a>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
