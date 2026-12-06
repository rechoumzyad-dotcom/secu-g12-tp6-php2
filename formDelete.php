<?php
// Ouverture de la session pour retrouver les variables de index.php vu dans les slides 125-126
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Suppression</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <!--  envoi avec POST vers deletePerson.php vu dans les slides 90-93 -->
        <form action="deletePerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="id">ID:</label>
                <!-- name="id" imposé par l'énoncé (TP slide 9) : sera lu avec $_POST['id'] vu dans le slide 91 -->
                <input type="number" id="id" name="id" class="form_field" min="1" required/>
            </div>
            <!-- container_btn : les classes btn_del et btn_consol de style.css n'agissent que dans ce conteneur -->
            <div id="container_btn">
                <!-- Bouton Supprimer : envoie le formulaire vers deletePerson.php  vu dans tp js2-->
                <button type="submit" class="btn_del">Supprimer</button>
                <!-- Bouton Annuler : retour à index.php sans rien modifier vu dans le tp js2 -->
                <button type="button" class="btn_consol" onclick="window.location.href='index.php'">Annuler</button>
            </div>
        </form>
    </div>
</body>
</html>