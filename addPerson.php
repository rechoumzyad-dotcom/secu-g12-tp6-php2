<?php
// Ouverture de la session pour modifier $persons, $lignes et $points vu dans les slides 125-126
session_start();

// Vérifier que le formulaire est complet (condition vu dans le slide 67 ; $_POST vu dans les slides 91-93
// Le champ points doit être un nombre (is_numeric)
if (!isset($_POST['nom'], $_POST['prenom'], $_POST['points'])
    || trim($_POST['nom']) === ''
    || trim($_POST['prenom']) === ''
    || !is_numeric($_POST['points'])) {
    // Formulaire incomplet : retour au formulaire d'ajout
    header('Location: formAdd.php');
    exit;
}

// Récupération des valeurs envoyées par formAdd.php (name="nom", "prenom", "points" vu dans le TP slide 8)
$nom    = trim($_POST['nom']);
$prenom = trim($_POST['prenom']);
// Conversion en entier typage et casting vu dans le slide 62
$pts    = (int) $_POST['points'];

// Récupération des variables stockées en session (tableaux associatifs vu dans le slide 64)
$persons = $_SESSION['persons'];
$lignes  = $_SESSION['lignes'];
$points  = $_SESSION['points'];

// Ajout d'une nouvelle personne (tableau associatif nom, prenom, points vu dans le slide 64)
// Le [] ajoute l'élément à la fin du tableau (tableaux indexés vu dans le slide 63)
$persons[] = ['nom' => $nom, 'prenom' => $prenom, 'points' => $pts];

// Mise à jour du compteur de lignes et du total (opérateurs ++ et += vu dans le slide 66)
$lignes++;
$points += $pts;

// Sauvegarder les nouvelles valeurs dans la session  vu dans le slide 126
$_SESSION['persons'] = $persons;
$_SESSION['lignes']  = $lignes;
$_SESSION['points']  = $points;

// Redirection vers index.php énoncé TP vu dans le  slide 8
header('Location: index.php');
exit;