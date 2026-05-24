<?php
require_once "connection.php";
$msg = "";

// Verificăm dacă a fost apăsat butonul de upload din formular
if(isset($_POST['upload'])){
    
    // Generăm calea și numele unic al imaginii exact cum ai făcut tu în laborator
    $target = "./images/" . md5(uniqid(time())) . basename($_FILES['image']['name']);
    $text = $_POST['text'];
    
    // Inserăm înregistrările în tabelul images (title și image)
    $sql = "INSERT INTO images(title, image) VALUES ('$text','$target')";
    mysqli_query($con, $sql);

    // Mutăm fișierul din zona temporară în folderul permanent ./images/
    if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
        header('location:index.php');
        exit();
    }else{
        // Mesajul tău original în caz de eroare la salvarea fișierului
        $msg = "Vai! Vai! Vai!!!";
        echo $msg;
    }
}
?>