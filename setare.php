<?php
// Setăm un cookie de test valabil o oră pentru cerințele de laborator
setcookie('laborator_cookie', 'Valoare_Test_Adapadost', time() + 3600, "/");
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 text-center" style="background:#fdfbfe;">
    <div class="card p-4 mx-auto shadow border-0" style="max-width:400px; border-top: 4px solid #4A154B !important;">
        <h3 style="color: #4A154B;" class="fw-bold">Cookie Setat!</h3>
        <p class="text-muted mt-2">Nume cookie: <code>laborator_cookie</code></p>
        <p class="p-2 bg-light border rounded">Valoare citită acum: <br><strong><?php echo $_COOKIE['laborator_cookie'] ?? 'Dă un Refresh paginii pentru a o citi!'; ?></strong></p>
        <a href="index.php" class="btn text-white w-100 mt-2" style="background: #D4AF37;">Înapoi la site</a>
    </div>
</body>
</html>