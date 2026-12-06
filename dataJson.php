<?php
// Ouverture de la session pour retrouver $persons, $lignes et $points sessions :vu dans slides 125-126
session_start();

// Récupération des variables stockées en session $_SESSION :vu dans le slide 126
// Si la session est vide (accès direct à la page), on utilise des valeurs par défaut condition :vu dans le slide 67
$persons = isset($_SESSION['persons']) ? $_SESSION['persons'] : [];
$lignes  = isset($_SESSION['lignes'])  ? $_SESSION['lignes']  : 0;
$points  = isset($_SESSION['points'])  ? $_SESSION['points']  : 0;

// Construction d'un tableau associatif regroupant les 3 variables tableaux associatifs :vu dans le slide 64
// Clés imposées par l'énoncé : data, lignes, points TP vu dans le slide 10
$resultat = [
    'data'   => $persons,
    'lignes' => $lignes,
    'points' => $points
];

// Encodage du tableau en JSON vu dans les slides 131-132
// JSON_UNESCAPED_UNICODE garde les accents lisibles (é,è, à...) vu dans le slide 132
$json = json_encode($resultat, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <!-- Affichage du JSON avec echo echo : vu dans le slide 61-->
        <p><?php echo $json; ?></p>

        <!-- container_btn : la classe btn_consol de style.css n'agit que dans ce conteneur -->
        <div id="container_btn">
            <!-- Bouton Retour : retour à index.php vu dans le TP slide 10-->
            <button type="button" class="btn_consol" onclick="window.location.href='index.php'">Retour</button>
        </div>
    </div>
</body>
</html>