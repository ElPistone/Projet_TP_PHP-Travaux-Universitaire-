<?php
include 'connect.php'; // Connexion à la base db_connect

$matricule = "";
$nom = "";
$prenom = "";
$adresse = "";
$filiere_actuelle = "";
$date_n = "";
$email = "";
$message = "";

// ÉTAPE 1 : Si on a cliqué sur "Rechercher"
if (isset($_POST['rechercher'])) {
    $mat_search = $_POST['matricule'];
    $res = $con->query("SELECT * FROM Etudiant WHERE matricule = '$mat_search'");
    
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $matricule = $row['matricule'];
        $nom = $row['nom'];
        $prenom = $row['prenom'];
        $adresse = $row['adresse'];
        $filiere_actuelle = $row['filiere'];
        $date_n = $row['date_naissance'];
        $email = $row['email'];
    } else {
        $message = "<div class='notification is-danger'>Étudiant introuvable.</div>";
    }
}

// ÉTAPE 2 : Si on a cliqué sur "Confirmer la modification"
if (isset($_POST['confirmer_update'])) {
    $mat = $_POST['matricule'];
    $n = $_POST['nom'];
    $p = $_POST['prenom'];
    $a = $_POST['adresse'];
    $f = $_POST['filiere'];
    $d = $_POST['date_naissance'];
    $e = $_POST['email'];

    $sql = "UPDATE Etudiant SET nom='$n', prenom='$p', adresse='$a', filiere='$f', date_naissance='$d', email='$e' WHERE matricule='$mat'";
    
    if ($con->query($sql) === TRUE) {
        // Message demandé par le TP : "Bonjour cher étudiant [Nom], tes informations ont été modifiées"
        $message = "<div class='notification is-success'>Bonjour cher étudiant <strong>$n $p</strong>, ayant la matricule <strong>$mat</strong>, tes informations ont été modifiées.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modifier un étudiant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
</head>
<body>
<section class="section">
    <div class="container">
        <div class="box">
            <h1 class="title">Modifier un étudiant</h1>
            <?php echo $message; ?>

            <form action="Update.php" method="POST">
                <div class="field is-horizontal has-background-light p-4 mb-5">
                    <div class="field-label is-normal">
                        <label class="label">Matricule à modifier</label>
                    </div>
                    <div class="field-body">
                        <div class="field has-addons">
                            <div class="control is-expanded">
                                <input class="input" type="text" name="matricule" value="<?php echo $matricule; ?>" required>
                            </div>
                            <div class="control">
                                <button type="submit" name="rechercher" class="button is-info">Rechercher</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="field is-horizontal">
                    <div class="field-label is-normal"><label class="label">Nom & Prénom</label></div>
                    <div class="field-body">
                        <div class="field"><input class="input" type="text" name="nom" value="<?php echo $nom; ?>"></div>
                        <div class="field"><input class="input" type="text" name="prenom" value="<?php echo $prenom; ?>"></div>
                    </div>
                </div>

                <div class="field is-horizontal">
                    <div class="field-label is-normal"><label class="label">Filière</label></div>
                    <div class="field-body">
                        <div class="field is-narrow">
                            <div class="select">
                                <select name="filiere">
                                    <?php
                                    $filieres = $con->query("SELECT NomF FROM Filiere");
                                    while($f = $filieres->fetch_assoc()) {
                                        $selected = ($f['NomF'] == $filiere_actuelle) ? "selected" : "";
                                        echo "<option value='".$f['NomF']."' $selected>".$f['NomF']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="field is-horizontal">
                    <div class="field-label is-normal"><label class="label">Adresse</label></div>
                    <div class="field-body">
                        <div class="field"><input class="input" type="text" name="adresse" value="<?php echo $adresse; ?>"></div>
                    </div>
                </div>

                <div class="field is-horizontal">
                    <div class="field-label is-normal"><label class="label">Naissance & Email</label></div>
                    <div class="field-body">
                        <div class="field"><input class="input" type="date" name="date_naissance" value="<?php echo $date_n; ?>"></div>
                        <div class="field"><input class="input" type="email" name="email" value="<?php echo $email; ?>"></div>
                    </div>
                </div>

                <div class="field is-horizontal mt-5">
                    <div class="field-label"></div>
                    <div class="field-body">
                        <div class="control">
                            <button type="submit" name="confirmer_update" class="button is-warning">Confirmer la modification</button>
                            <a href="Lister.php" class="button is-light">Annuler</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
</body>
</html>