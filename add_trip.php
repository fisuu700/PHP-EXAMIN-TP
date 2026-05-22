<?php
require_once 'db.php';
require_once 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $departure = trim($_POST['departure']);
    $destination = trim($_POST['destination']);
    $date = $_POST['date'];
    $seats = (int)$_POST['seats'];
    $price = (float)$_POST['price'];

    if (empty($departure) || empty($destination) || empty($date) || $seats <= 0 || $price < 0) {
        $error = "Veuillez remplir tous les champs correctement.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO trips (user_id, departure, destination, date, seats, price) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$_SESSION['user_id'], $departure, $destination, $date, $seats, $price])) {
            $success = "Trajet ajouté avec succès !";
        } else {
            $error = "Une erreur est survenue.";
        }
    }
}
?>

<div class="container">
    <div class="auth-container" style="max-width: 600px;">
        <h2>Proposer un trajet</h2>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="add_trip.php" method="POST">
            <div class="form-group">
                <label for="departure">Ville de départ</label>
                <input type="text" id="departure" name="departure" required>
            </div>
            <div class="form-group">
                <label for="destination">Ville d'arrivée</label>
                <input type="text" id="destination" name="destination" required>
            </div>
            <div class="form-group">
                <label for="date">Date du voyage</label>
                <input type="date" id="date" name="date" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="seats">Places disponibles</label>
                    <input type="number" id="seats" name="seats" min="1" required>
                </div>
                <div class="form-group">
                    <label for="price">Prix par place (€)</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Publier le trajet</button>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>
