<?php
include 'connect.php'; // Connexion à la BDD [cite: 74]

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mat = $_POST['matricule'];
    $nom = $_POST['nom'];
    $pre = $_POST['prenom'];
    $adr = $_POST['adresse'];
    $dat = $_POST['date_naissance'];
    $ema = $_POST['email'];
    $fil = $_POST['filiere'];

    $sql = "INSERT INTO Etudiant (matricule, nom, prenom, adresse, date_naissance, email, filiere) 
            VALUES ('$mat', '$nom', '$pre', '$adr', '$dat', '$ema', '$fil')";

    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">';
    echo '<section class="section"><div class="container">';

    if ($con->query($sql) === TRUE) {
        // Message de confirmation demandé par le TP [cite: 96]
        echo "<div class='notification is-success'>";
        echo "Bonjour cher étudiant <strong>$nom $pre</strong>, ayant la matricule <strong>$mat</strong>. Vous êtes inscrit.";
        echo "</div>";
    } else {
        echo "<div class='notification is-danger'>Erreur : " . $con->error . "</div>";
    }
    
    echo '<a href="liste.php" class="button is-link">Voir la liste</a>';
    echo '</div></section>';
}
?>