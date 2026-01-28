<?php
/**
 * ============================================================================
 * Page de Connexion
 * ============================================================================
 * Formulaire d'authentification des utilisateurs
 */

require_once __DIR__ . '/db.php';

$message = '';
$message_class = '';

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['first_name'] = $user['first_name'];
            header('Location: ../index.php');
            exit();
        } else {
            $message = "❌ Email ou mot de passe incorrect.";
            $message_class = 'is-danger';
        }
    } else {
        $message = "❌ Veuillez remplir tous les champs.";
        $message_class = 'is-warning';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - MonSite</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" role="navigation" aria-label="main navigation">
        <div class="navbar-brand">
            <a class="navbar-item" href="../index.php">
                <i class="fas fa-home mr-2"></i>
                <strong>MonSite</strong>
            </a>
        </div>
        <div class="navbar-menu">
            <div class="navbar-end">
                <div class="navbar-item">
                    <div class="buttons">
                        <a class="button is-light" href="register.php">
                            Inscription
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="columns is-centered mt-6 mb-6">
        <div class="column is-2"></div>
                    <!-- FORMULAIRE-->
                    <div class="column is-6">
                        <div class="box">
                        <h1 class="title has-text-centered mb-6">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Connexion
                        </h1>
                        <!-- Message d'erreur -->
                        <?php if ($message): ?>
                            <div class="notification <?= $message_class ?>">
                                <button class="delete"></button>
                                <?= $message ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" novalidate>
                            <!-- Email -->
                            <div class="field is-horizontal">
                                <label class="field-label">
                                    Email<span class="has-text-danger">*</span>
                                </label>
                                <div class="field-body" style="margin-bottom: -20px;">
                                    <div class="field">
                                        <div class="control has-icons-left">
                                            <input class="input" type="email" name="email" placeholder="exemple@email.com" required autocomplete="email">
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-envelope"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mot de passe -->
                            <div class="field is-horizontal">
                                <label class="field-label">
                                    Mot de passe<span class="has-text-danger">*</span>
                                </label>
                                <div class="field-body" style="margin-bottom: -20px;">
                                    <div class="field">
                                        <div class="control has-icons-left">
                                            <input class="input" type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bouton de connexion -->
                            <div class="columns">
                                <div class="column is-one-third"></div>
                                <div class="column is-one-third">
                                        <div class="control">
                                            <button class="button is-primary is-fullwidth" type="submit">
                                                <i class="fas fa-sign-in-alt mr-2"></i>
                                                <strong>Se connecter</strong>
                                            </button>
                                        </div>
                                </div>
                            </div>

                            <!-- Lien d'inscription -->
                            <div class="has-text-centered">
                                <p>
                                    Pas encore de compte ? 
                                    <a href="register.php">
                                        <strong>Inscrivez-vous ici</strong>
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                    </div>
        <div class="column is-2"></div>         
    </div>

    <!-- Footer -->
    <footer class="footer mt-6">
        <div class="content has-text-centered">
            <p>
                <strong>Système d'authentification sécurisé</strong>
            </p>
            <p class="mt-2">
                © <?= date('Y') ?> MonSite - Tous droits réservés
            </p>
        </div>
    </footer>

    <!-- Font Awesome -->
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    <!-- Script pour les messages -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.notification .delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    this.parentElement.remove();
                });
            });
        });
    </script>
</body>
</html>