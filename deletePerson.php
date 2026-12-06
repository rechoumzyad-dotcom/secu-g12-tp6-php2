<?php
// Ouverture de la session pour modifier $persons, $lignes et $points vu dans les slides 125-126
session_start();

// Vérifier que l'id a bien été envoyé en POST (condition vu en slide 67 ; $_POST vu en slides 91-93)
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    // Redirection vers index.php énoncé TP vu dans le  slide 9
    header('Location: index.php');
    exit;
}

// Conversion de l'id en entier typage et casting vu dans le slide 62
$id = (int) $_POST['id'];

// Récupération des variables stockées en session tableaux associatifs vu dans le slide 64
$persons = $_SESSION['persons'];
$lignes  = $_SESSION['lignes'];
$points  = $_SESSION['points'];

// L'id correspond au numéro de ligne (1..$lignes) : vérification condition vu dans le slide 67 ; opérateurs vu dans le slide 66
if ($id >= 1 && $id <= count($persons)) { // count() : vu dans le slide 65
    // Le numéro de ligne commence à 1 alors que l'index du tableau commence à 0
    $index = $id - 1;

    // Retirer les points de la personne supprimée du total opérateur -= vu dans le slide 66)
    $points -= $persons[$index]['points'];

    // Supprimer l'élément du tableau (array_splice vu dans le slide 65)
    array_splice($persons, $index, 1);

    // Une ligne de moins (opérateur -- vu dans le slide 66)
    $lignes--;

    // Sauvegarder les nouvelles valeurs dans la session vu dans le slide 126
    $_SESSION['persons'] = $persons;
    $_SESSION['lignes']  = $lignes;
    $_SESSION['points']  = $points;
}

// Redirection vers index.php énoncé TP vu dans le  slide 9
header('Location: index.php');
exit;