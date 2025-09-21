<?php
session_start();

/*
    La grille s'affiche de la manière suivante :
    La ligne du haut est la ligne de départ,
    la ligne du bas est celle tout en haut.
*/
$grille = array(
    array(0,0,0,0,0,0,0),   //Ligne 0
    array(0,0,0,0,0,0,0),   //Ligne 1
    array(0,0,0,0,0,0,0),   //Ligne 2
    array(0,0,0,0,0,0,0),   //Ligne 3
    array(0,0,0,0,0,0,0),   //Ligne 4
    array(0,0,0,0,0,0,0),   //Ligne 5
);
$_SESSION["grille"] = $grille;
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Puissance 4</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Questrial&family=Silkscreen&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <h1>Puissance 4</h1>
    <p>Alignez 4 pions de la même couleur pour gagner la partie.</p>
    <p>Vous pouvez les aligner en horizontal, vertical et diagonal.</p>
    <form action="display.php" method="get">
        Decidez quel joueur démarrera la partie :
        <table class="choixAlignes">
            <tr><td style="color: crimson"><input type="radio" name="joueur" value="-1" required>Rouge</td></tr>
            <tr><td style="color: #ffc002"><input type="radio" name="joueur" value="1" required>Jaune</td></tr>
        </table>
        <br><input type="submit" value="Démarrer la partie">
    </form>
    <footer>
        <p>Made by Yanis Groffier</p>
    </footer>
</body>
</html>