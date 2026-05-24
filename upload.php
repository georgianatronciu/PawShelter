<?php
include 'connection.php';

// Protecție zonă securizată: doar adminul are voie aici
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";

if (isset($_POST['submit_upload'])) {
    $nume = $_POST['nume'];
    $tip = $_POST['tip_animal'];
    $rasa = $_POST['rasa'];
    $varsta = $_POST['varsta'];
    
    // Gestionare fișier imagine
    $target_dir = "images/";
    $image_file = $_FILES["fileToUpload"];
    $image_name = basename($image_file["name"]);
    $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    
    // Validare simplă extensie
    $extensi_permise = array("jpg", "jpeg", "png");
    
    if (!in_array($image_ext, $extensi_permise)) {
        $msg = "Eroare: Doar fișierele JPG, JPEG și PNG sunt permise!";
    } elseif ($image_file["size"] > 5000000) { // Limita 5MB
        $msg = "Eroare: Fișierul este prea mare (maxim 5MB)!";
    } else {
        // Redenumire fișier cu un cod unic md5 pentru siguranță
        $new_image_name = md5(time() . $image_name) . '.' . $image_ext;
        $target_file = $target_dir . $new_image_name;
        
        if (move_uploaded_file($image_file["tmp_name"], $target_file)) {
            $manager = new AnimalManager($con);
            if ($manager->adaugaAnimal($nume, $tip, $rasa, $varsta, $target_file)) {
                header("Location: index.php");
                exit();
            } else {
                $msg = "Eroare la salvarea în baza de date.";
            }
        } else {
            $msg = "Eroare la încărcarea fizică a imaginii pe server.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă Animal - PawShelter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #fdfbfe;" class="py-5">

<div class="container" style="max-width: 500px;">
    <div class="card p-4 shadow-sm border border-2" style="border-top: 5px solid #D4AF37 !important;">
        <h4 class="text-center mb-4 fw-bold" style="color: #4A154B;">Înregistrare Animal Nou</h4>
        
        <?php if(!empty($msg)): ?>
            <div class="alert alert-danger py-2 small text-center"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="upload.php" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nume animal:</label>
                <input type="text" name="nume" class="form-control" placeholder="Ex: Bobiță, Azorel" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Tip animal:</label>
                <select name="tip_animal" class="form-select">
                    <option value="Câine">Câine</option>
                    <option value="Pisică">Pisică</option>
                    <option value="Iepure">Iepure</option>
                    <option value="Altul">Altul</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Rasă / Specie:</label>
                <input type="text" name="rasa" class="form-control" placeholder="Ex: Golden Retriever, Metis" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Vârstă aproximativă:</label>
                <input type="text" name="varsta" class="form-control" placeholder="Ex: 3 luni, 2 ani" required>
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Fotografie animal (.jpg, .png):</label>
                <input type="file" name="fileToUpload" class="form-control" required>
            </div>

            <button type="submit" name="submit_upload" class="btn btn-warning text-white w-100 fw-bold" style="background: #D4AF37;">Adaugă în adăpost</button>
            <a href="index.php" class="btn btn-link w-100 text-decoration-none text-muted btn-sm mt-2">Renunță și înapoi</a>
        </form>
    </div>
</div>

</body>
</html>