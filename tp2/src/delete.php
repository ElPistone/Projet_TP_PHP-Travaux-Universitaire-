<?php
include 'connect.php'; // Connexion à la base db_connect

$matricule = "";
$nom = "";
$prenom = "";
$message = "";
$details_visibles = false;

// ÉTAPE 1 : Rechercher l'étudiant avant de supprimer
if (isset($_POST['rechercher'])) {
    $mat_search = $_POST['matricule'];
    $res = $con->query("SELECT * FROM Etudiant WHERE matricule = '$mat_search'");
    
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $matricule = $row['matricule'];
        $nom = $row['nom'];
        $prenom = $row['prenom'];
        $details_visibles = true;
    } else {
        $message = "<div class='notification is-warning'>Aucun étudiant trouvé avec le matricule $mat_search.</div>";
    }
}

// ÉTAPE 2 : Confirmation de la suppression
if (isset($_POST['confirmer_delete'])) {
    $mat = $_POST['matricule'];
    $n = $_POST['nom'];
    $p = $_POST['prenom'];

    $sql = "DELETE FROM Etudiant WHERE matricule = '$mat'";
    
    if ($con->query($sql) === TRUE) {
        // Message exact demandé par le TP (Figure 3)
        $message = "<div class='notification is-danger'>";
        $message .= "L'étudiant <strong>$n $p</strong>, ayant la matricule <strong>$mat</strong>, a été supprimé avec succès.";
        $message .= "</div>";
    } else {
        $message = "<div class='notification is-black'>Erreur lors de la suppression : " . $con->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Supprimer un étudiant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<section class="section">
    <div class="container">
        <div class="columns is-centered">
            <div class="column is-two-thirds">
                <div class="box">
                    <h1 class="title has-text-danger">Suppression d'un étudiant</h1>
                    <?php echo $message; ?>

                    <form action="Delete.php" method="POST">
                        <div class="field is-horizontal">
                            <div class="field-label is-normal">
                                <label class="label">Matricule</label>
                            </div>
                            <div class="field-body">
                                <div class="field has-addons">
                                    <div class="control is-expanded">
                                        <input class="input" type="text" name="matricule" value="<?php echo $matricule; ?>" placeholder="Entrez le matricule à supprimer" required>
                                    </div>
                                    <div class="control">
                                        <button type="submit" name="rechercher" class="button is-info">
                                            <span class="icon"><i class="fas fa-search"></i></span>
                                            <span>Trouver</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if ($details_visibles): ?>
                        <div class="notification is-light mt-5">
                            <p class="subtitle is-5">Voulez-vous vraiment supprimer cet étudiant ?</p>
                            
                            <div class="field is-horizontal">
                                <div class="field-label"><label class="label">Nom :</label></div>
                                <div class="field-body"><div class="field"><p class="control"><?php echo $nom; ?></p></div></div>
                            </div>
                            <input type="hidden" name="nom" value="<?php echo $nom; ?>">
                            
                            <div class="field is-horizontal">
                                <div class="field-label"><label class="label">Prénom :</label></div>
                                <div class="field-body"><div class="field"><p class="control"><?php echo $prenom; ?></p></div></div>
                            </div>
                            <input type="hidden" name="prenom" value="<?php echo $prenom; ?>">

                            <div class="buttons is-right mt-4">
                                <button type="submit" name="confirmer_delete" class="button is-danger is-outlined">
                                    Confirmer la suppression définitive
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="buttons mt-6">
                            <a href="../index.php" class="button is-light">Retour au formulaire</a>
                            <a href="liste.php" class="button is-link is-light">Voir la liste</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
</body>
</html>