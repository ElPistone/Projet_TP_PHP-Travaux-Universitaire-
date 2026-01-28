<?php 
    $users = [];
    if($_SERVER['REQUEST_METHOD']=== 'POST'){
        // Récupération des données
        $nom = isset($_POST['nom']) ? htmlspecialchars(trim($_POST['nom'])) : '';
        $prenom = isset($_POST['prenom']) ? htmlspecialchars(trim($_POST['prenom'])) : '';
        $adresse = isset($_POST['adresse']) ? htmlspecialchars(trim($_POST['adresse'])) : '';
        $code_postal = isset($_POST['code_postal']) ? htmlspecialchars(trim($_POST['code_postal'])) : '';
        $ville = isset($_POST['ville']) ? htmlspecialchars(trim($_POST['ville'])) : '';



    }else {
        echo "vos infos sont incorrects";
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des inscrits</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
</head>
<body>
    <h1 class="title is-size-2 mt-6 ml-6" >Tableau des infos de l'utilisateur</h1>
    <table class="table mt-6 ml-6 is-striped" >
        <thead>
            <tr>
                <td>Nom</td>
                <td>Prenom</td>
                <td>Adresse</td>
                <td>Code Postal </td>
                <td>Ville</td>
            </tr>
        </thead>
        <tbody>
            <?php 
                echo "<tr>";
                echo "<td>" . htmlspecialchars($nom) . "</td>";
                echo "<td>" . htmlspecialchars($prenom) . "</td>";
                echo "<td>" . htmlspecialchars($adresse) . "</td>";
                echo "<td>" . htmlspecialchars($code_postal) . "</td>";
                echo "<td>" . htmlspecialchars($ville) . "</td>";

                echo "</tr>";        
            ?>
        </tbody>

    </table>
    
</body>
</html>