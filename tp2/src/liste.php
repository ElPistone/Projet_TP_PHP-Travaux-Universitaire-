<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des étudiants</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
</head>
<body>
<section class="section">
    <div class="container">
        <h1 class="title">Liste des Étudiants</h1>
        <table class="table is-bordered is-striped is-narrow is-hoverable is-fullwidth">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Adresse</th>
                    <th>Filière</th>
                    <th>Naissance</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'connect.php';
                $result = $con->query("SELECT * FROM Etudiant");
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['matricule']}</td>
                            <td>{$row['nom']}</td>
                            <td>{$row['prenom']}</td>
                            <td>{$row['adresse']}</td>
                            <td>{$row['filiere']}</td>
                            <td>{$row['date_naissance']}</td>
                            <td>{$row['email']}</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="../index.php" class="button is-light">Retour au formulaire</a>
    </div>
</section>
</body>
</html>