<?php
include 'connexion.php';

// 1. Récupérer les informations actuelles de l'œuvre
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($connexion, "SELECT * FROM Etudiants WHERE id_etudiant = $id");
    $etu = mysqli_fetch_assoc($result);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'insertion d'un étudiant</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

    <?php include "menu.php"; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm p-4">
                    <div class="text-center mb-4">
                        <h1 class="fw-bold">Modification</h1>
                        <p class="text-muted">Modifier les Infos de l'Etudiant</p>
                    </div>

                    <form action="modifierEtud_action.php" method="POST">

                        <input type="hidden" name="id_etudiant" value="<?php echo $etu['id_etudiant']; ?>">    

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nom:</label>
                            <input type="text" name="nom" class="form-control" value="<?php echo $etu['nom']; ?>" placeholder="Ex: Toto" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Prenom:</label>
                            <input type="text" name="prenom" class="form-control" value="<?php echo $etu['prenom']; ?>" placeholder="Ex: Jean" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Adresse:</label>
                            <input type="text" name="adresse" class="form-control" value="<?php echo $etu['adresse']; ?>" placeholder="Ex: Bénin,Cotonou,Pk10" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email:</label>
                            <input type="text" name="email" class="form-control" value="<?php echo $etu['email']; ?>" placeholder="Ex: example@gmail.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Téléphone:</label>
                            <input type="text" name="telephone" class="form-control" value="<?php echo $etu['telephone']; ?>" placeholder="Ex: 0144669857" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Classe:</label>
                            <input type="text" name="classe" class="form-control" value="<?php echo $etu['classe']; ?>" placeholder="Ex: 3ème année" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="modifier" class="btn btn-primary btn-lg">
                                Enregistrer les Modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>