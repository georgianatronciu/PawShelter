<?php
include 'connection.php';

// Verificăm dacă suntem admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$manager = new AnimalManager($con);
$id = intval($_GET['id']);
$animal = mysqli_fetch_array($manager->getAnimalDupaId($id));

if (isset($_POST['submit_edit'])) {
    $nume = $_POST['nume'];
    $tip = $_POST['tip_animal'];
    $rasa = $_POST['rasa'];
    $varsta = $_POST['varsta'];
    $imagine_noua = null;

    // Verificăm dacă s-a încărcat o poză nouă
    if (!empty($_FILES["fileToUpload"]["name"])) {
        $target_dir = "images/";
        $new_image_name = md5(time()) . '.' . pathinfo($_FILES["fileToUpload"]["name"], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_dir . $new_image_name)) {
            $imagine_noua = $target_dir . $new_image_name;
        }
    }

    $manager->editeazaAnimal($id, $nume, $tip, $rasa, $varsta, $imagine_noua);
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Editare Animal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container" style="max-width: 500px;">
    <div class="card p-4 shadow">
        <h4>Editează animal</h4>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Nume:</label>
                <input type="text" name="nume" class="form-control" value="<?php echo htmlspecialchars($animal['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Tip:</label>
                <select name="tip_animal" class="form-select">
                    <option value="Câine" <?php if($animal['tip_animal'] == 'Câine') echo 'selected'; ?>>Câine</option>
                    <option value="Pisică" <?php if($animal['tip_animal'] == 'Pisică') echo 'selected'; ?>>Pisică</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Rasă:</label>
                <input type="text" name="rasa" class="form-control" value="<?php echo htmlspecialchars($animal['rasa']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Vârstă:</label>
                <input type="text" name="varsta" class="form-control" value="<?php echo htmlspecialchars($animal['varsta']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Poză nouă (lasă gol dacă nu vrei să o schimbi):</label>
                <input type="file" name="fileToUpload" class="form-control">
            </div>
            <button type="submit" name="submit_edit" class="btn btn-warning w-100">Salvează Modificările</button>
        </form>
    </div>
</div>
</body>
</html>