<?php
include "connexion.php";


if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Préparation de la requête de suppression
    $sql = "DELETE FROM Etudiants WHERE id_etudiant = $id";

    if (mysqli_query($connexion, $sql)) {
        // Redirection vers la liste des œuvres avec un message de succès
        header("Location: listeEtudiants.php?msg=suppression_ok");
    } else {
        // Affichage de l'erreur en cas de problème technique
        echo "Erreur lors de la suppression : " . mysqli_error($connexion);
    }
} else {
    header("Location: listeEtudiants.php");
}
?>