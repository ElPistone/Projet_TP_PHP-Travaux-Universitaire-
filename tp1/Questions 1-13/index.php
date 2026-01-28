<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP1</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="section">
        <div class="container">
            <h1 class="title is-size-1">TP1</h1>
            <ul>
                <!-- Exercice 1 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined">Exercice 1 : Affichage de Message</h2>
                    <?php
                        echo '<p>Ceci est une ligne créée uniquement en PHP.</p>';
                        echo '<p>Ceci est la 2ième phrase créée en PHP.</p>';
                        echo '<a href="https://stgi.univ-fcomte.fr/">Visiter le site de l\'UFR STGI</a>';
                    ?>
                </li>

                <!-- Exercice 2 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined">Exercice 2 : Utilisation de Variables</h2>
                    <?php
                        // Déclaration et initialisation des variables
                        $nom = "Jarray";
                        $prenom = "Ridha";

                        /* Affichage avec 2 commandes echo */
                        echo $nom;
                        echo " ";
                        echo $prenom;

                        echo "<br>";

                        /* Affichage avec 1 seule commande echo (une seule chaîne) */
                        echo "Jarray Ridha";

                        echo "<br>";

                        /* Affichage avec 1 commande echo + concaténation */
                        echo $nom . " " . $prenom;
                    ?>
                </li>

                <!-- Exercice 3 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined">Exercice 3 : Calcul sur les Variables</h2>
                    <?php
                        // Déclaration des constantes
                        $TVA = 0.206;
                        $Prix = 150;
                        $Nombre = 10;


                        // Calcul des prix HT et TTC
                        $prixHT = $Prix * $Nombre;
                        $prixTTC = $prixHT * (1 + $TVA);
                        echo "Le prix HT pour ". $Nombre .  " est de : " . $prixHT . " €<br>";
                        echo "Le prix TTC pour " . $Nombre . " est de : " . $prixTTC . " €<br>";
                        echo "<br>";

                        // Affichage des types des variables
                        echo "Type de la variable TVA : " . gettype($TVA) . "<br>";
                        echo "Type de la variable Nombre : " . gettype($Nombre) . "<br>";
                        echo "Type de la variable Prix : " . gettype($Prix) . "<br>";
                        echo "Type de la variable PrixHT : " . gettype($prixHT) . "<br>";
                        echo "Type de la variable PrixTTC : " . gettype($prixTTC) . "<br>";
                    ?>
                </li>

                <!-- Exercice 4 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined">Exercice 4 : Calcul et Comparaison des prix</h2>
                    <?php
                        // Déclaration et initialisation des variables
                        $prix_table = 150;
                        $prix_armoire = 50;
                        $Nombre = 10;

                        // Calcul du prix HT 
                        echo "Le prix HT pour ". $Nombre. " armoires est : ". ( $Nombre * $prix_armoire ) . " €<br>";
                        echo $prix_table > $prix_armoire ? 
                        "Le prix de la table (". $prix_table . "€) est plus élevé que celui de l'armoire (". $prix_armoire . "€)." 
                        : "Le prix de l'armoire (". $prix_armoire . "€) est plus élevé que celui de la table (". $prix_table . "€).";
                    ?>
                </li>

                <!-- Exercice 5 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined">Exercice 5 : Calcul de la somme des entiers de 1 à n</h2>
                    <?php
                        $nbr = 10;
                        $somme_for = 0;
                        for ($i = 1; $i <= $nbr; $i++)$somme_for += $i;
                        echo "La somme des entiers de 1 à " . $nbr . " avec FOR est : ". $somme_for;
                        echo "<br>";
                        $somme_while = 0;
                        $compteur  = 1;
                        while ($compteur <= $nbr) {
                            $somme_while += $compteur;
                            $compteur++;
                        }
                        echo "La somme des entiers de 1 à " . $nbr . " avec WHILE est : " . $somme_while;
                    ?>
                </li>

                <!-- Exercice 6 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined">Exercice 6 : Triangle Rectangle avec des caractères *</h2>
                    <?php
                        $taille = 5;

                        for ($i = 1; $i <= $taille; $i++) {
                            for ($j = 1; $j <= $i; $j++) {
                                echo "*";
                            }
                            echo "<br>";
                        }
                    ?>
                </li>

                <!-- Exercice 7 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined">Exercice 7 : Division de Nombes</h2>
                    <?php
                        $nombre1 = 2;
                        $nombre2 = 1;

                        if ($nombre2 == 0) {
                            echo '<p class= "has-text-danger">Erreur : Division par zéro n\'est pas permise.</p>';
                        }
                        echo "<p class= \"has-text-primary\">Le résultat de la division de " . $nombre1 . " par " . $nombre2 . "est : ". $nombre1 / $nombre2 . "</p>";
                    ?>

                </li>

                <!-- Exercice 8 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined ">Exercice 8 : Validation de Nom de Variables</h2>
                    <?php
                        echo"Parmi les variables suivantes : mavar, \$mavar, \$var5, \$_mavar,\$_5var, \$__élément1, \$hotel4*,";
                        echo "<br>";
                        echo "Voici ceux qui ont un nom valide : \$mavar, \$var5, \$_mavar, \$_5var et \$élément ";
                    ?>
                </li>

                <!-- Exercice 9 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined">Exercice 9 : Affichage des niveaux de Titres</h2>
                    <?php 
                        for ($i = 1; $i < 7 ; $i++)
                            echo"<h$i  class =\" title is-size-$i \">Titre de niveau $i <h$i>";
                    ?>
                </li>

                <!-- Exercice 10 -->
                <li>
                    <h2 class="subtitle is-size-3 has-text-danger is-underlined">Exercice 10 : Table d'addition </h2>
                    <table class="table is-bordered">
                        <tbody>
                            <tr>
                                <?php 
                                    $nbr = 11;
                                    $j= $nbr-1;
                                    for($i= 1 ; $i<$nbr ; $i++){
                                        echo '<th>' . $i . " + " . $j . " = " . $i + $j . '</th>';
                                        $j--;
                                    }
                                ?>                                
                            </tr>
                        </tbody>
                    </table>
                </li>

                <!-- Exercice 11 -->
                <li>
                    <h2 class="title is-size-3 is-underlined has-text-danger">Exercice 11 : Affichage du contenu d'un tableau</h2>
                    <?php 
                        // Déclaration et initialisation de mon tableau
                        $mesNotes = [13, 12.5, 16, 16, 20];
                        
                        // Affichage du contenu 
                        // Utilisation de print_r
                        echo "1. Affichage du contenu avec print_r : ";
                        print_r($mesNotes);
                        echo " NB : on peut utiliser la balise 'pre' pour un meilleur affichage";
                        // Utilisation FOR
                        echo "<br> 2. Affichage du contenu de tableau avec la boucle FOR : [";
                        for ($i=0 ; $i<sizeof($mesNotes) ; $i++){ 
                            echo $mesNotes[$i];
                            if (!($i+1 == sizeof($mesNotes))) echo", ";
                        }
                        echo "]";
                        // Utilisation FOREACH
                        echo "<br> 3. Affichage du contenu de tableau avec la boucle FOREACH : [";
                        foreach ($mesNotes as $note)
                            echo $note. ", ";
                        echo "]";


                    ?>
                </li>

                <!-- Exercice 12 -->
                <li>
                    <h2 class="title is-size-3 has-text-danger is-underlined">Exercice 12 : Tableau Multidimensionnel</h2>
                    <table class="table is-fullwidth is-striped">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Ville de Résidence</th>
                                <th>Age</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $Citoyens = array(
                                    "Diaby" => ["Mamadou Dian", "Belfort", 30],
                                    "Camara" => ["El hadj Siré", "Faranah", 25],
                                    "Diallo" => ["Ibrahima", "Paris", 24],
                                    "Sylla" => ["Alseny Lisandro", "Marrakech", 27],
                                    "Balbaky" => ["Doudou", "Rabat", 18],
                                    "Souaré" => ["Mamadi", "Marrakech", 20],
                                    "Barry" => ["Cheikh Oumar", "Marrakech", 31],
                                    "Bah" => ["Abdourahmane", "Conakry", 19]
                                );

                                foreach ($Citoyens as $nom => $infos) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($nom) . "</td>";
                                    echo "<td>" . htmlspecialchars($infos[0]) . "</td>";
                                    echo "<td>" . htmlspecialchars($infos[1]) . "</td>";
                                    echo "<td>" . htmlspecialchars($infos[2]) . "</td>";
                                    echo "</tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </li>

                <!-- Exercice 13 -->
                <li>
                    <h2 class="title is-size-3 has-text-danger is-underlined">Exercice 13 : Tableau Multidimensionnel Associatif à Plusieurs Niveaux</h2>
                    <table class="table is-fullwidth is-striped">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Ville de Résidence</th>
                                <th>Age</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $Citoyens = array(
                                    "Diaby" => array(
                                        "prenom" => "Mamadou Dian",
                                        "ville_residence" => "Belfort",
                                        "age" => "30"
                                    ),
                                    "Camara" => array(
                                        "prenom" => "El hadj Siré",
                                        "ville_residence" => "Faranah",
                                        "age" => "25"
                                    ),
                                    "Diallo" => array(
                                        "prenom" => "Ibrahima",
                                        "ville_residence" => "Paris",
                                        "age" => "24"
                                    ),
                                    "Sylla" => array(
                                        "prenom" => "Alseny Lisandro",
                                        "ville_residence" => "Marrakech",
                                        "age" => "27"
                                    ),
                                    "Balbaky" => array(
                                        "prenom" => "Doudou",
                                        "ville_residence" => "Rabat",
                                        "age" => "18"
                                    ),
                                    "Souaré" => array(
                                        "prenom" => "Mamadi",
                                        "ville_residence" => "Marrakech",
                                        "age" => "20"
                                    ),
                                    "Barry" => array(
                                        "prenom" => "Cheikh Oumar",
                                        "ville_residence" => "Marrakech",
                                        "age" => "31"
                                    ),
                                    "Bah" => array(
                                        "prenom" => "Abdourahmane",
                                        "ville_residence" => "Conakry",
                                        "age" => "19"
                                    )
                                );

                                foreach ($Citoyens as $nom => $infos) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($nom) . "</td>";
                                    echo "<td>" . htmlspecialchars($infos['prenom']) . "</td>";
                                    echo "<td>" . htmlspecialchars($infos['ville_residence']) . "</td>";
                                    echo "<td>" . htmlspecialchars($infos['age']) . "</td>";
                                    echo "</tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </li>

            </ul>

        </div>
    </section>
    
</body>
</html>