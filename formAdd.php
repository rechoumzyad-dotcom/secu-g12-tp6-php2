<?php
// Ouverture de la session pour retrouver les variables de index.php vu dans les slides 125-126
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!--  envoi avec POST vers addPerson.php vu dans les slides 90-93 -->
<form action="addPerson.php"  method="POST">
<label >Nom:</label>
<input type="text" name="nom" required/></br></br>
<label >Prenom:</label>
<input type="text" name="prenom" required/></br></br>

<label >points:</label>
<input type="number" name="points" required/></br></br>
<div>
<button type="submit" class="btn_add">Ajouter</button>
</div>
</form>




</body>
</html>