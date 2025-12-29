<?php
session_start();
@include 'database.php';

// Sécurité
if (
    empty($_GET['pickup']) ||
    empty($_GET['dropoff']) ||
    empty($_GET['start_date']) ||
    empty($_GET['end_date'])
) {
    header("Location: navigateur.php");
    exit;
}

$pickup     = mysqli_real_escape_string($conn, $_GET['pickup']);
$dropoff    = mysqli_real_escape_string($conn, $_GET['dropoff']);
$start_date = $_GET['start_date'];
$end_date   = $_GET['end_date'];

if ($start_date > $end_date) {
    die("❌ Dates invalides");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats de recherche - BlueRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">

    <h2 class="text-center mb-4">🚗 Voitures disponibles</h2>

    <div class="alert alert-info text-center">
        <strong>Prise en charge :</strong> <?= $pickup ?> |
        <strong>Restitution :</strong> <?= $dropoff ?> |
        <strong>Du :</strong> <?= $start_date ?> |
        <strong>Au :</strong> <?= $end_date ?>
    </div>

    <div class="row g-4">

<?php
$sql = "
SELECT * FROM voiture
WHERE
    Localisation = '$pickup'
    AND Localisationf = '$dropoff'
    AND Available <= '$start_date'
    AND Availablef >= '$end_date'
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0):
    while ($car = mysqli_fetch_assoc($result)):
?>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <img src="<?= $car['image'] ?>" class="card-img-top"
                     style="height:180px;object-fit:contain;">

                <div class="card-body">
                    <h5 class="fw-bold">
                        <?= $car['Brand'] ?> <?= $car['Name'] ?>
                    </h5>

                    <ul class="list-unstyled small">
                        <li>🚘 Année : <?= $car['Year'] ?></li>
                        <li>📍 <?= $car['Localisation'] ?> → <?= $car['Localisationf'] ?></li>
                        <li>🛣️ <?= number_format($car['Distance']) ?> km</li>
                        <li>🔢 Plaque : <?= $car['Plate'] ?></li>
                    </ul>

                    <p class="fw-bold text-primary">
                        <?= $car['Price'] ?> DH / jour
                    </p>

                    <form action="reservation.php" method="POST">
                        <input type="hidden" name="car_id" value="<?= $car['Id'] ?>">
                        <input type="hidden" name="start_date" value="<?= $start_date ?>">
                        <input type="hidden" name="end_date" value="<?= $end_date ?>">

                        <button class="btn btn-primary w-100">
                            Réserver
                        </button>
                    </form>
                </div>
            </div>
        </div>

<?php
    endwhile;
else:
?>
        <div class="col-12 text-center">
            <p class="text-muted">Aucune voiture disponible pour ces critères.</p>
        </div>
<?php endif; ?>

    </div>
</div>

</body>
</html>
