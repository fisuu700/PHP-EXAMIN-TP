<?php
require_once 'db.php';
require_once 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle Deletion
if (isset($_POST['delete_trip_id'])) {
    $stmt = $pdo->prepare("DELETE FROM trips WHERE id = ? AND user_id = ?");
    $stmt->execute([$_POST['delete_trip_id'], $user_id]);
    header("Location: my_trips.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM trips WHERE user_id = ? ORDER BY date DESC");
$stmt->execute([$user_id]);
$trips = $stmt->fetchAll();
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Mes trajets proposés</h1>
        <a href="add_trip.php" class="btn btn-primary">+ Proposer un trajet</a>
    </div>

    <div class="card-grid">
        <?php if (count($trips) > 0): ?>
            <?php foreach ($trips as $trip): ?>
                <div class="card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <span style="font-weight: 700; color: var(--primary);"><?php echo htmlspecialchars($trip['departure']); ?> → <?php echo htmlspecialchars($trip['destination']); ?></span>
                        <span style="font-weight: 800;"><?php echo number_format($trip['price'], 2); ?> €</span>
                    </div>
                    <div style="margin-bottom: 1.5rem; font-size: 0.9rem; color: var(--text-light);">
                        <p>📅 <?php echo date('d/m/Y', strtotime($trip['date'])); ?></p>
                        <p>🪑 <?php echo $trip['seats']; ?> places au total</p>
                    </div>
                    
                    <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce trajet ?');">
                        <input type="hidden" name="delete_trip_id" value="<?php echo $trip['id']; ?>">
                        <button type="submit" class="btn btn-outline" style="width: 100%; border-color: #ef4444; color: #ef4444;">Supprimer le trajet</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center" style="grid-column: 1 / -1; padding: 4rem; color: var(--text-light);">Vous n'avez pas encore proposé de trajets.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>
