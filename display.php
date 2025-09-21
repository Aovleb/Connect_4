<!DOCTYPE html>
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
<?php
session_start();
//Initialisation et récup des variables
    if($_SESSION["joueur"]==''){
        $joueur = $_GET["joueur"];
    }else{
        $joueur = $_SESSION["joueur"];
    }

//Mettre la pièce dans la colonne
    if (isset($_GET["colonne_selectionnee"])) {
        $colonne = $_GET["colonne_selectionnee"];
//        print_r($colonne);
//        print_r($joueur);

        $i = 5;
        while ($_SESSION["grille"][$i][$colonne] != 0 && $i > -1) {
            $i--;
        }
        $_SESSION["grille"][$i][$colonne] = $joueur;

        if ($joueur == 1) {
            $joueur = -1;
        } else/*if($joueur==-1)*/ {
            $joueur = 1;
        }
        $_SESSION["joueur"] = $joueur;
    }

//Vérif si 4 pièces sont alignées
//Vérif horizontale
    for ($i = 0; $i < 6; $i++) {
        for ($j = 0; $j < 4; $j++) {
            if (
                $_SESSION["grille"][$i][$j] != 0 &&
                ($_SESSION["grille"][$i][$j] == $_SESSION["grille"][$i][$j + 1]) &&
                ($_SESSION["grille"][$i][$j + 1] == $_SESSION["grille"][$i][$j + 2]) &&
                ($_SESSION["grille"][$i][$j + 2] == $_SESSION["grille"][$i][$j + 3])){
                header("Location: resultat.php");
            }
        }
    }

//Vérif verticale
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 7; $j++) {
            if (
                $_SESSION["grille"][$i][$j] != 0 &&
                ($_SESSION["grille"][$i][$j] == $_SESSION["grille"][$i + 1][$j]) &&
                ($_SESSION["grille"][$i + 1][$j] == $_SESSION["grille"][$i + 2][$j]) &&
                ($_SESSION["grille"][$i + 2][$j] == $_SESSION["grille"][$i + 3][$j])){
                header("Location: resultat.php");
            }
        }
    }

//Vérif diagonale croissante
    for ($i = 3; $i < 6; $i++) {
        for ($j = 0; $j < 4; $j++) {
            if (
                $_SESSION["grille"][$i][$j] != 0 &&
                ($_SESSION["grille"][$i][$j] == $_SESSION["grille"][$i - 1][$j + 1]) &&
                ($_SESSION["grille"][$i - 1][$j + 1] == $_SESSION["grille"][$i - 2][$j + 2]) &&
                ($_SESSION["grille"][$i - 2][$j + 2] == $_SESSION["grille"][$i - 3][$j + 3])){
                header("Location: resultat.php");
            }
        }
    }

//Vérif diagonale décroissante
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 4; $j++) {
            if (
                $_SESSION["grille"][$i][$j] != 0 &&
                ($_SESSION["grille"][$i][$j] == $_SESSION["grille"][$i + 1][$j + 1]) &&
                ($_SESSION["grille"][$i + 1][$j + 1] == $_SESSION["grille"][$i + 2][$j + 2]) &&
                ($_SESSION["grille"][$i + 2][$j + 2] == $_SESSION["grille"][$i + 3][$j + 3])){
                header("Location: resultat.php");
            }
        }
    }

//Affichage de la grille de jeu
    $grille = $_SESSION["grille"];
    echo "<table class='grilleDeJeu'>";
        for ($i = 0; $i < 6; $i++){
            echo "<tr>";
            for ($j = 0; $j < 7; $j++){
                if($grille[$i][$j]==1){
                    echo "<td class='case1'>" . $grille[$i][$j] . "</td>";
                }elseif($grille[$i][$j]==-1){
                    echo "<td class='case-1'>" . $grille[$i][$j] . "</td>";
                }elseif($grille[$i][$j]==0){
                    echo "<td class='case0'>" . $grille[$i][$j] . "</td>";
                }
            }
            echo"</tr>";
        }
    echo"</table>";

//Demander à l'utilisateur la colonne
    ?>
    <form method="get">
        Choisissez un emplacement où placer votre pion
        <table class="choixAlignes">
            <tr>
            <?php
              for ($i=0;$i<7;$i++){
                echo "<td class='case'><input type='radio' name='colonne_selectionnee' value='$i' required></td>";
              }
            ?>
            </tr>
        </table>
        <input type='submit' value='Valider'>
    </form>
    <footer>
        <p>Made by Yanis Groffier</p>
    </footer>
</body>
</html>
