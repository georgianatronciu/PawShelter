<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// Logica ta de contorizare a numărului de accesări pe durata sesiunii
if(isset($_SESSION['vizi_count'])) { 
    $_SESSION['vizi_count']++; 
} else { 
    $_SESSION['vizi_count'] = 1; 
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-5 text-center" style="background:#fdfbfe;">
    <div class="card p-4 mx-auto shadow border-0" style="max-width:400px; border-top: 4px solid #4A154B !important;">
        <h3 style="color: #4A154B;" class="fw-bold">Număr de vizite:</h3>
        <p class="text-muted small">Contorizează de câte ori ai accesat această pagină în sesiunea curentă.</p>
        <div class="alert fs-3 my-3 fw-bold text-white mb-4" style="background: #4A154B;">
            <?php echo $_SESSION['vizi_count']; ?>
        </div>
        <a href="index.php" class="btn text-white w-100" style="background: #D4AF37;">Înapoi la site</a>
    </div>
</body>
</html>