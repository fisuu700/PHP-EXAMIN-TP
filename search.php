<?php
require_once 'db.php';
require_once 'header.php';

$departure = $_GET['departure'] ?? '';
$destination = $_GET['destination'] ?? '';
$date = $_GET['date'] ?? '';

$query = "SELECT t.*, u.name as driver_name 
          FROM trips t 
          JOIN users u ON t.user_id = u.id 
          WHERE t.seats > (SELECT COUNT(*) FROM bookings b WHERE b.trip_id = t.id)";

$params = [];
if ($departure) {
    $query .= " AND t.departure LIKE ?";
    $params[] = "%$departure%";
}
if ($destination) {
    $query .= " AND t.destination LIKE ?";
    $params[] = "%$destination%";
}
if ($date) {
    $query .= " AND t.date = ?";
    $params[] = $date;
}

$query .= " ORDER BY t.date ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$trips = $stmt->fetchAll();

// Handle Booking
if (isset($_POST['book_trip_id']) && isset($_SESSION['user_id'])) {
    $trip_id = $_POST['book_trip_id'];
    $user_id = $_SESSION['user_id'];

    // Check if already booked
    $check = $pdo->prepare("SELECT id FROM bookings WHERE user_id = ? AND trip_id = ?");
    $check->execute([$user_id, $trip_id]);
    
    if (!$check->fetch()) {
        $book = $pdo->prepare("INSERT INTO bookings (user_id, trip_id) VALUES (?, ?)");
        $book->execute([$user_id, $trip_id]);
        echo "<script>alert('Réservation réussie !'); window.location.href='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Vous avez déjà réservé ce trajet.');</script>";
    }
}
?>

<div class="container">
    <section class="search-form mb-4" style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow);">
        <h2 class="mb-4">Trouver un trajet</h2>
        <form action="search.php" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; align-items: end;">
            <div class="form-group mb-0">
                <label>Départ</label>
                <input type="text" name="departure" value="<?php echo htmlspecialchars($departure); ?>" placeholder="Ex: Paris">
            </div>
            <div class="form-group mb-0">
                <label>Arrivée</label>
                <input type="text" name="destination" value="<?php echo htmlspecialchars($destination); ?>" placeholder="Ex: Lyon">
            </div>
            <div class="form-group mb-0">
                <label>Date</label>
                <input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </form>
    </section>

    <div class="card-grid">
        <?php if (count($trips) > 0): ?>
            <?php foreach ($trips as $trip): ?>
                <div class="card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <span style="font-weight: 700; color: var(--primary);"><?php echo htmlspecialchars($trip['departure']); ?> → <?php echo htmlspecialchars($trip['destination']); ?></span>
                        <span style="font-weight: 800; font-size: 1.2rem;"><?php echo number_format($trip['price'], 2); ?> €</span>
                    </div>
                    <div style="margin-bottom: 1rem; font-size: 0.9rem; color: var(--text-light);">
                        <p>📅 <?php echo date('d/m/Y', strtotime($trip['date'])); ?></p>
                        <p>👤 Conducteur: <?php echo htmlspecialchars($trip['driver_name']); ?></p>
                    </div>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($trip['user_id'] != $_SESSION['user_id']): ?>
                            <form method="POST">
                                <input type="hidden" name="book_trip_id" value="<?php echo $trip['id']; ?>">
                                <button type="submit" class="btn btn-primary" style="width: 100%;">Réserver une place</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-outline" style="width: 100%; cursor: default;" disabled>Votre trajet</button>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline" style="width: 100%; text-align: center;">Connectez-vous pour réserver</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center" style="grid-column: 1 / -1; padding: 4rem; color: var(--text-light);">Aucun trajet trouvé pour ces critères.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>
