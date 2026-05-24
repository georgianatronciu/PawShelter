<?php
include 'connection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$msg = "";

if (isset($_POST['submit_login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $rol = $_POST['rol']; // Preluăm rolul ales: admin sau client
    $captcha_user = isset($_POST['captcha']) ? intval($_POST['captcha']) : 0;
    $remember = isset($_POST['remember']);

    // 1. Verificăm CAPTCHA (valabil pentru ambele roluri)
    if (!isset($_SESSION['captcha_ans']) || $captcha_user !== $_SESSION['captcha_ans']) {
        $msg = "Codul CAPTCHA este greșit! Încearcă din nou.";
    } else {
        
        // 2. LOGICĂ PENTRU CLIENT (Om normal)
        if ($rol === 'client') {
            // Nu verificăm o parolă fixă din BD, lăsăm utilizatorul să intre cu orice nume dorește!
            $_SESSION['user'] = $user;
            $_SESSION['rol'] = 'client'; // Salvăm că este un simplu client
            
            unset($_SESSION['captcha_ans']);
            header("Location: index.php");
            exit();
        } 
        
        // 3. LOGICĂ PENTRU ADMINISTRATOR
        else if ($rol === 'admin') {
            $auth = new Autentificare($con);
            if ($auth->login($user, $pass, $remember)) {
                $_SESSION['rol'] = 'admin'; // Salvăm că este administrator
                unset($_SESSION['captcha_ans']);
                header("Location: index.php");
                exit();
            } else {
                $msg = "Date de conectare incorecte pentru Administrator! (admin / admin123)";
            }
        }
    }
}

// Generare CAPTCHA
if (empty($msg) || !isset($_SESSION['captcha_ans'])) {
    $num1 = rand(1, 9);
    $num2 = rand(1, 9);
    $_SESSION['captcha_ans'] = $num1 + $num2;
    $_SESSION['captcha_text'] = "Cât face $num1 + $num2 ?";
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Autentificare - PawShelter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #fdfbfe;" class="d-flex align-items-center vh-100">

<div class="container" style="max-width: 400px;">
    <div class="card p-4 shadow-sm border border-2" style="border-top: 5px solid #4A154B !important;">
        <h4 class="text-center mb-4 fw-bold" style="color: #4A154B;">Conectare PawShelter</h4>
        
        <?php if(!empty($msg)): ?>
            <div class="alert alert-danger py-2 small text-center"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Vreau să mă conectez ca:</label>
                <select name="rol" id="rolSelect" class="form-select" onchange="AjusteazaFormular()">
                    <option value="client">Om normal / Client (Oricine)</option>
                    <option value="admin">Administrator / Angajat</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nume utilizator:</label>
                <input type="text" name="username" class="form-control" placeholder="Introduceți numele dvs." required>
            </div>
            
            <div class="mb-3" id="zonaParola" style="display: none;">
                <label class="form-label small fw-bold text-secondary">Parolă Admin:</label>
                <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Ex: admin123">
            </div>
            
            <div class="mb-3 p-3 bg-light rounded text-center border">
                <label class="form-label small fw-bold text-dark mb-2 d-block"><?php echo $_SESSION['captcha_text']; ?></label>
                <input type="number" name="captcha" class="form-control form-control-sm text-center mx-auto" style="max-width: 120px;" required>
            </div>

            <div class="mb-4 form-check" id="zonaRemember" style="display: none;">
                <input type="checkbox" name="remember" class="form-check-input" id="rememberCheck">
                <label class="form-check-label small text-muted" for="rememberCheck">Ține-mă minte pe acest dispozitiv</label>
            </div>

            <button type="submit" name="submit_login" class="btn text-white w-100 fw-bold" style="background: #4A154B;">Intră în cont</button>
            <a href="index.php" class="btn btn-link w-100 text-decoration-none text-muted btn-sm mt-2">Înapoi la site public</a>
        </form>
    </div>
</div>

<script>
// Funcție simplă JS care ascunde parola pentru clienți și o cere doar pentru admini
function AjusteazaFormular() {
    var rol = document.getElementById("rolSelect").value;
    var zonaParola = document.getElementById("zonaParola");
    var zonaRemember = document.getElementById("zonaRemember");
    var passwordInput = document.getElementById("passwordInput");

    if (rol === "admin") {
        zonaParola.style.display = "block";
        zonaRemember.style.display = "block";
        passwordInput.setAttribute("required", "required");
    } else {
        zonaParola.style.display = "none";
        zonaRemember.style.display = "none";
        passwordInput.removeAttribute("required");
    }
}
// Rulăm funcția și la început pentru a inițializa corect pagina
AjusteazaFormular();
</script>

</body>
</html>