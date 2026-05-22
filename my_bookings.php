<?php
require_once 'db.php';
require_once 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle Cancellation
if (isset($_POST['cancel_booking_id'])) {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$_POST['cancel_booking_id'], $user_id]);
    header("Location: my_bookings.php");
    exit();
}

$stmt = $pdo->prepare("SELECT b.id as booking_id, t.*, u.name as driver_name 
                       FROM bookings b 
                       JOIN trips t ON b.trip_id = t.id 
                       JOIN users u ON t.user_id = u.id 
                       WHERE b.user_id = ? 
                       ORDER BY t.date ASC");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>

<div class="container">
    <h1 class="mb-4">Mes réservations</h1>

    <div class="card-grid">
        <?php if (count($bookings) > 0): ?>
            <?php foreach ($bookings as $booking): ?>
                <div class="card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <span style="font-weight: 700; color: var(--secondary);"><?php echo htmlspecialchars($booking['departure']); ?> → <?php echo htmlspecialchars($booking['destination']); ?></span>
                        <span style="font-weight: 800;"><?php echo number_format($booking['price'], 2); ?> €</span>
                    </div>
                    <div style="margin-bottom: 1.5rem; font-size: 0.9rem; color: var(--text-light);">
                        <p>📅 <?php echo date('d/m/Y', strtotime($booking['date'])); ?></p>
                        <p>👤 Conducteur: <?php echo htmlspecialchars($booking['driver_name']); ?></p>
                    </div>
                    
                    <form method="POST" onsubmit="return confirm('Voulez-vous vraiment annuler cette réservation ?');">
                        <input type="hidden" name="cancel_booking_id" value="<?php echo $booking['booking_id']; ?>">
                        <button type="submit" class="btn btn-outline" style="width: 100%; border-color: #ef4444; color: #ef4444;">Annuler la réservation</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center" style="grid-column: 1 / -1; padding: 4rem; color: var(--text-light);">Vous n'avez aucune réservation en cours.</p>
            <div class="text-center" style="grid-column: 1 / -1;">
                <a href="search.php" class="btn btn-primary">Rechercher un trajet</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>
