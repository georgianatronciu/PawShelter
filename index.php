<?php
include 'connection.php';

// Verificăm dacă vizitatorul are un cookie activ de tip "Remember Me"
$auth = new Autentificare($con);
$auth->verificaCookie();

// Preluăm toate animalele din baza de date apelând prima metodă din clasa POO
$manager = new AnimalManager($con);
$query = $manager->getToateAnimalele();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>PawShelter - Adăpost Animale Iași</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --mov: #4A154B; --auriu: #D4AF37; }
        body { background-color: #fdfbfe; }
        .bg-mov { background-color: var(--mov) !important; }
        .text-auriu { color: var(--auriu) !important; }
        .btn-mov { background-color: var(--mov); color: white; }
        .btn-mov:hover { background-color: #350f36; color: white; }
        .btn-auriu { background-color: var(--auriu); color: white; }
        .btn-auriu:hover { background-color: #bfa030; color: white; }
        .border-auriu { border-left: 4px solid var(--auriu) !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-mov shadow mb-4">
    <div class="container">
        <a class="navbar-brand text-auriu fw-bold" href="index.php">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="var(--auriu)" class="d-inline-block align-text-top me-2">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
            </svg>
            PawShelter UAIC
        </a>
        <div>
            <?php if(isset($_SESSION['user'])): ?>
                <span class="text-white me-2">Salut, <strong class="text-auriu"><?php echo htmlspecialchars($_SESSION['user']); ?></strong> 
                    <span class="badge bg-secondary text-lowercase"><?php echo isset($_SESSION['rol']) ? $_SESSION['rol'] : 'client'; ?></span>
                </span>
                
                <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                    <a href="upload.php" class="btn btn-sm btn-auriu">Adaugă Animal (Upload)</a>
                <?php endif; ?>
                
                <a href="logout.php" class="btn btn-sm btn-outline-light ms-2">Deconectare</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-sm btn-auriu">Autentificare / Intrare cont</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row">
        
        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow-sm mb-3">
                <h6 class="fw-bold text-dark border-bottom pb-2">Link-uri Laborator</h6>
                <ol class="ps-3 m-0 text-muted">
                    <li class="mb-2"><a href="setare.php" class="text-decoration-none text-dark">Setare/citire cookie</a></li>
                    <li><a href="visits.php" class="text-decoration-none text-dark">Number of visits</a></li>
                </ol>
            </div>
            
            <div class="card p-3 shadow-sm text-center">
                <h6 class="fw-bold text-secondary mb-2">Mesaj Canvas Animal</h6>
                <canvas id="canvasMesaj" width="200" height="40" style="border:1px dashed var(--mov); background:#fff;" class="mx-auto"></canvas>
            </div>
        </div>

        <div class="col-md-9">
            <div class="bg-white p-4 rounded shadow-sm mb-4 border">
                <h3 class="mb-4" style="color: var(--mov);">Animăluțele noastre înscrise</h3>
                
                <table class="table table-striped align-middle border">
                    <thead class="bg-mov text-white">
                        <tr>
                            <th>Nume / Descriere</th>
                            <th>Imagine (Link BD)</th>
                            <th class="text-center">Interacțiune Socială</th>
                            <th class="text-center">Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($row = mysqli_fetch_array($query)){ ?>
                        <tr class="border-auriu">
                            <td class="fw-bold"><?php echo htmlspecialchars($row['title']);?></td>
                            <td><img src="<?php echo htmlspecialchars($row['image']);?>" width="80" height="80" class="img-thumbnail" style="object-fit: cover;"></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary btn-like" data-id="<?php echo $row['id']; ?>">Like</button>
                                <button class="btn btn-sm btn-outline-secondary btn-share" data-title="<?php echo htmlspecialchars($row['title']); ?>">Share</button>
                            </td>
                            <td class="text-center">
                                <a href="view.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-success">View</a>
                                
                                <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                                    <a href="edit.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-warning ms-1">Edit</a>
                                    <a href="delete.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Sigur doriți ștergerea permanentă?')">Delete</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-white p-4 rounded shadow-sm border">
                <h4 class="mb-3" style="color: var(--mov);">Prezentare Multimedia</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <small class="fw-bold text-secondary d-block mb-1">Clip YouTube:</small>
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/zylSLCSRURs" allowfullscreen class="rounded"></iframe>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="fw-bold text-secondary d-block mb-1">Clip Local MP4 & Sunet Local MP3:</small>
                        <video controls class="w-100 mb-2 rounded" style="height:100px; background:#000;">
                            <source src="media/video.mp4" type="video/mp4">
                        </video>
                        <audio controls class="w-100">
                            <source src="media/sunet.mp3" type="audio/mpeg">
                        </audio>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="fw-bold text-secondary d-block mb-1">Locația Adăpostului (Hartă Google Maps centrată pe UAIC Iași):</small>
                    <div class="ratio ratio-21x9">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2712.1436423078443!2d27.571403176928812!3d47.17364171836173!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40cafb61af5eb6b5%3A0x2f34272cb23190a6!2sUniversitatea%20%E2%80%9EAlexandru%20Ioan%20Cuza%E2%80%9D%20din%20Ia%C8%99i!5e0!3m2!1sro!2sro!4v1716584200000!5m2!1sro!2sro" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded border"></iframe>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<footer class="bg-mov text-white text-center py-3 mt-5">
    <p class="m-0 small">© 2026 PawShelter Proiect Laborator. Creat pentru UAIC Iași.</p>
</footer>

<script src="js/canvas_draw.js"></script>
<script src="js/social_buttons.js"></script>
</body>
</html>