<?php
include 'connexion.php';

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
                        <h1 class="fw-bold">Insertion d'Etudiant</h1>
                        <p class="text-muted">Ajouter un nouveau Etudiant</p>
                    </div>

                    <form action="nouveauEtud_action.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nom:</label>
                            <input type="text" name="nom" class="form-control" placeholder="Ex: Toto" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Prenom:</label>
                            <input type="text" name="prenom" class="form-control" placeholder="Ex: Jean" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Adresse:</label>
                            <input type="text" name="adresse" class="form-control" placeholder="Ex: Bénin,Cotonou,Pk10" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email:</label>
                            <input type="text" name="email" class="form-control" placeholder="Ex: example@gmail.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Téléphone:</label>
                            <input type="text" name="telephone" class="form-control" placeholder="Ex: 0144669857" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Classe:</label>
                            <input type="text" name="classe" class="form-control" placeholder="Ex: 3ème année" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="ajouter" class="btn btn-primary btn-lg">
                                Enregistrer les Etudiants
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>