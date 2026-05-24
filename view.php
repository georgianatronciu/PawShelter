<?php
include 'connection.php';

// 1. Verificăm dacă avem un ID în adresă (ex: view.php?id=1)
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$manager = new AnimalManager($con);
$id = intval($_GET['id']);

// 2. Luăm datele din baza de date folosind metoda din AnimalManager
$result = $manager->getAnimalDupaId($id);

// 3. Extragem datele din rezultat
$animal = mysqli_fetch_array($result);

if (!$animal) {
    die("Eroare: Acest animal nu există în baza de date.");
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Detalii - <?php echo htmlspecialchars($animal['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-mov { background-color: #4A154B; }
        .text-auriu { color: #D4AF37; }
    </style>
</head>
<body style="background: #fdfbfe;">

<nav class="navbar navbar-dark bg-mov shadow mb-4">
    <div class="container">
        <a class="navbar-brand text-auriu fw-bold" href="index.php">PawShelter - Detalii Animal</a>
    </div>
</nav>

<div class="container py-4">
    <div class="card shadow-sm border-0 p-4">
        <div class="row">
            <div class="col-md-5">
                <img src="<?php echo htmlspecialchars($animal['image']); ?>" class="img-fluid rounded shadow-sm" alt="Imagine animal">
            </div>
            <div class="col-md-7">
                <h2 class="fw-bold text-mov"><?php echo htmlspecialchars($animal['title']); ?></h2>
                <hr>
                <p><strong>Specie:</strong> <?php echo htmlspecialchars($animal['tip_animal']); ?></p>
                <p><strong>Rasă:</strong> <?php echo htmlspecialchars($animal['rasa']); ?></p>
                <p><strong>Vârstă:</strong> <?php echo htmlspecialchars($animal['varsta']); ?></p>
                
                <div class="mt-4">
                    <a href="index.php" class="btn btn-secondary">Înapoi la listă</a>
                    <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                        <a href="edit.php?id=<?php echo $animal['id'];?>" class="btn btn-warning">Editează</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>