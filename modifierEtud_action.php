<?php 
require_once('connexion.php'); 

if (isset($_POST["modifier"])){
    // Récupération des données
    $id = $_POST['id_etudiant'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $classe = $_POST['classe'];

    // CORRECTION DE LA REQUETE SQL :
    // 1. Ajout des guillemets simples autour des variables texte
    // 2. Ajout des virgules manquantes entre les champs
    // 3. Correction de la clause WHERE pour utiliser la variable $id
    $sql = "UPDATE Etudiants SET 
            nom = '$nom', 
            prenom = '$prenom', 
            adresse = '$adresse', 
            email = '$email', 
            telephone = '$telephone', 
            classe = '$classe'
            WHERE id_etudiant = $id";

    if (mysqli_query($connexion, $sql)) {
        header("Location: listeEtudiants.php");
        exit(); // Toujours ajouter exit() après une redirection header
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
}
?>