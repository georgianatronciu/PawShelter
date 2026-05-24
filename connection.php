<?php
// Conectare la serverul MySQL
$con = mysqli_connect("mysql_db", "root", "toor");

if (mysqli_connect_errno()) {
    echo "Eroare conectare: " . mysqli_connect_error();
}

// 1. Asigură-te că baza de date "images" există
mysqli_query($con, "CREATE DATABASE IF NOT EXISTS images");
mysqli_select_db($con, "images");

// 2. Asigură-te că tabelul "images" există
mysqli_query($con, "CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    tip_animal VARCHAR(50) DEFAULT 'Câine',
    rasa VARCHAR(100) DEFAULT 'Metis',
    varsta VARCHAR(50) DEFAULT 'Pui',
    image VARCHAR(255)
)");

// 3. Asigură-te că tabelul "users" există (pentru login)
mysqli_query($con, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
)");

// Verifică dacă există userul admin, dacă nu, creează-l
$check_admin = mysqli_query($con, "SELECT * FROM users WHERE username='admin'");
if (mysqli_num_rows($check_admin) == 0) {
    mysqli_query($con, "INSERT INTO users (username, password) VALUES ('admin', 'admin123')");
}

if (session_status() === PHP_SESSION_NONE) { session_start(); }

class Autentificare {
    private $db;
    public function __construct($conexiune) { $this->db = $conexiune; }
    
    public function login($user, $pass) {
        $user = mysqli_real_escape_string($this->db, $user);
        $pass = mysqli_real_escape_string($this->db, $pass);
        $q = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
        $res = mysqli_query($this->db, $q);
        if (mysqli_num_rows($res) == 1) {
            $_SESSION['user'] = $user;
            $_SESSION['rol'] = 'admin';
            return true;
        }
        return false;
    }
    public function verificaCookie() {
        if (!isset($_SESSION['user']) && isset($_COOKIE['remember_me'])) {
            $_SESSION['user'] = 'admin';
            $_SESSION['rol'] = 'admin';
        }
    }
}

class AnimalManager {
    private $db;
    public function __construct($conexiune) { $this->db = $conexiune; }
    
    public function getToateAnimalele() {
        return mysqli_query($this->db, "SELECT * FROM images ORDER BY id DESC");
    }
    
    public function adaugaAnimal($nume, $tip, $rasa, $varsta, $cale_imagine) {
        $nume = mysqli_real_escape_string($this->db, $nume);
        $tip = mysqli_real_escape_string($this->db, $tip);
        $rasa = mysqli_real_escape_string($this->db, $rasa);
        $varsta = mysqli_real_escape_string($this->db, $varsta);
        $cale_imagine = mysqli_real_escape_string($this->db, $cale_imagine);
        return mysqli_query($this->db, "INSERT INTO images (title, tip_animal, rasa, varsta, image) VALUES ('$nume', '$tip', '$rasa', '$varsta', '$cale_imagine')");
    }
    public function getAnimalDupaId($id) {
        $id = intval($id);
        return mysqli_query($this->db, "SELECT * FROM images WHERE id=$id");
    }
    public function editeazaAnimal($id, $nume, $tip, $rasa, $varsta, $cale_imagine = null) {
        $id = intval($id);
        $nume = mysqli_real_escape_string($this->db, $nume);
        $tip = mysqli_real_escape_string($this->db, $tip);
        $rasa = mysqli_real_escape_string($this->db, $rasa);
        $varsta = mysqli_real_escape_string($this->db, $varsta);

        if ($cale_imagine) {
            $cale_imagine = mysqli_real_escape_string($this->db, $cale_imagine);
            $q = "UPDATE images SET title='$nume', tip_animal='$tip', rasa='$rasa', varsta='$varsta', image='$cale_imagine' WHERE id=$id";
        } else {
            $q = "UPDATE images SET title='$nume', tip_animal='$tip', rasa='$rasa', varsta='$varsta' WHERE id=$id";
        }
        return mysqli_query($this->db, $q);
    }
}
?>