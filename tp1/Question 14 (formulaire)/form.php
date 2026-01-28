<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Adresse Client</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="columns mt-6">
        <div class="column is-one-fifth"></div>
        <div class="column is-three-fifths">
            <div class="box">
                <h1 class="title is-size-2">Adresse Client</h1>
                <form action="./src/traitement.php" method="POST" >
                    <!-- Nom et Prénom -->
                    <div class="field is-horizontal">
                        <div class="field-label is-normal">
                            <label class="label">Info</label>
                        </div>
                        <div class="field-body">
                            <div class="field">
                                <p class="control is-expanded has-icons-left">
                                    <input class="input" type="text" placeholder="Nom" name="nom" required>
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-user"></i>
                                    </span>
                                </p>
                            </div>
                            <div class="field">
                                <p class="control is-expanded has-icons-left">
                                    <input class="input" type="text" placeholder="Prénom" name="prenom" required>
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-user"></i>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Adresse -->
                    <div class="field is-horizontal">
                        <div class="field-label is-normal">
                            <label class="label">Adresse</label>
                        </div>
                        <div class="field-body">
                            <div class="field">
                                <p class="control is-expanded has-icons-left">
                                    <input class="input" type="text" placeholder="Numéro et rue" name="adresse" required>
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-home"></i>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Ville et Code Postal -->
                    <div class="field is-horizontal">
                        <div class="field-label is-normal">
                            <label class="label">Résidence</label>
                        </div>
                        <div class="field-body">
                            <div class="field">
                                <p class="control is-expanded has-icons-left">
                                    <input class="input" type="text" placeholder="Code Postal" name="code_postal" required>
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                </p>
                            </div>
                            <div class="field">
                                <p class="control is-expanded has-icons-left">
                                    <input class="input" type="text" placeholder="Ville" name="ville" required>
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-city"></i>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton d'envoi -->
                    <div class="field is-horizontal">
                        <div class="field-label">
                            <!-- Espace vide pour l'alignement -->
                        </div>
                        <div class="field-body">
                            <div class="field">
                                <div class="control">
                                    <button class="button is-primary" type="submit">
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Envoyer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>