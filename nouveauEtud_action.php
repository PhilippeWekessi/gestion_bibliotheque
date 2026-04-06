<?php
include 'connexion.php';

if(isset($_POST['ajouter'])){
    
    // 1. Récupération des données
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $email = htmlspecialchars($_POST['email']);
    $telephone = $_POST['telephone'];
    $classe = $_POST['classe'];

    // 3. Requête INSERT
    $sql = "INSERT INTO Etudiants (nom, prenom, adresse, email, telephone, classe) 
            VALUES ('$nom', '$prenom', '$adresse', '$email', '$telephone', '$classe')";
    
    if (mysqli_query($connexion, $sql)) {
        header("Location: listeEtudiants.php");
    } else {
        echo "Erreur SQL : " . mysqli_error($connexion);
    }
}
?>