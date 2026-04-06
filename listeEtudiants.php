<?php 
require_once('connexion.php'); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Pages des Etudiants</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <?php include "menu.php"; ?>
    
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des Etudiants</h2>
        <a href="nouveauEtudiant.php" class="btn btn-success">Ajouter un Nouveau</a>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Adresse</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Classe</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Correction de la requête (ajout des guillemets et du point-virgule)
            $sql = "SELECT * FROM Etudiants"; 
            
            $resultat = mysqli_query($connexion, $sql);

            if (mysqli_num_rows($resultat) > 0) {
                while($row = mysqli_fetch_assoc($resultat)) {
                    echo "<tr>";
                        // Affichage de chaque champ selon les colonnes de la base 
                        echo "<td>" . $row['nom'] . "</td>";
                        echo "<td>" . $row['prenom'] . "</td>";
                        echo "<td>" . $row['adresse'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['telephone'] . "</td>";
                        echo "<td>" . $row['classe'] . "</td>";
                        echo "<td>
                            <a href='modifierEtudiant.php?id=".$row['id_etudiant']."' class='btn btn-sm btn-warning'>Modifier</a>
                            <a href='deleteEtu_action.php?id=".$row['id_etudiant']."' class='btn btn-sm btn-danger' onclick='return confirmer()'>Supprimer</a>
                        </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>Aucun étudiant trouvé</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
<script>
function confirmer() {
    return confirm("Voulez-vous vraiment supprimer cet étudiant ?");
}
</script>

</body>
</html>