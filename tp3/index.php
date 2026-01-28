<?php
/**
 * ============================================================================
 * Page d'Accueil - Tableau de Bord
 * ============================================================================
 * Page sécurisée - Accessible uniquement après authentification
 */

require_once __DIR__ . '/src/db.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: src/login.php');
    exit();
}

// Mettre à jour la date de dernière connexion
$stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);

// Récupérer les infos utilisateur pour afficher la dernière connexion
$stmt = $pdo->prepare("SELECT last_login FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_info = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - MonSite</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header_footer.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" role="navigation" aria-label="main navigation">
        <div class="navbar-brand">
            <a class="navbar-item" href="index.php">
                <i class="fas fa-home mr-2"></i>
                <strong>MonSite</strong>
            </a>
        </div>
        <div class="navbar-menu">
            <div class="navbar-end">
                <div class="navbar-item">
                    <div class="buttons">
                        <div class="dropdown is-right is-hoverable">
                            <div class="dropdown-trigger">
                                <button class="button is-light" aria-haspopup="true" aria-controls="dropdown-menu">
                                    <span class="icon is-small mr-2">
                                        <i class="fas fa-user-circle"></i>
                                    </span>
                                    <span><?= htmlspecialchars($_SESSION['first_name']) ?></span>
                                    <span class="icon is-small">
                                        <i class="fas fa-angle-down" aria-hidden="true"></i>
                                    </span>
                                </button>
                            </div>
                            <div class="dropdown-menu" id="dropdown-menu" role="menu">
                                <div class="dropdown-content">
                                    <a href="src/profile.php" class="dropdown-item">
                                        <i class="fas fa-user mr-2"></i>
                                        Mon profil
                                    </a>
                                    <a href="#" class="dropdown-item">
                                        <i class="fas fa-cog mr-2"></i>
                                        Paramètres
                                    </a>
                                    <hr class="dropdown-divider">
                                    <a href="logout.php" class="dropdown-item has-text-danger">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        Déconnexion
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
        <div class="columns my-6 px-6">
            <div class="column is-1 is-2-mobile"></div>
            <div class="column is-10">
                <!-- Titre et bienvenue -->
                <div class="box">
                    <h1 class="title is-2">
                        <i class="fas fa-home mr-3"></i>
                        Tableau de bord
                    </h1>
                                
                     <!-- Message de bienvenue -->
                    <div class="notification is-primary is-light mt-4 mb-5">
                        <div class="columns is-vcentered">
                            <div class="column is-9">
                                <p class="subtitle is-4">
                                    <i class="fas fa-smile mr-2"></i>
                                    Bon retour, <strong><?= htmlspecialchars($_SESSION['first_name']) ?></strong> !
                                </p>
                                <p class="is-size-5" style="color: #555;">
                                    Vous êtes connecté en tant que <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
                                </p>
                            </div>
                            <div class="column is-3 has-text-right">
                                <span class="tag is-primary is-medium">
                                    <i class="fas fa-user-shield mr-2"></i>
                                    Utilisateur
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Cartes de statistiques -->
                    <div class="columns stats-cards">
                        <div class="column is-3">
                            <div class="card">
                                <div class="card-content has-text-centered">
                                    <div class="card-icon has-text-info">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <p class="card-title">Inscription</p>
                                    <p class="card-value"><?= date('d/m/Y') ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="column is-3">
                            <div class="card">
                                <div class="card-content has-text-centered">
                                    <div class="card-icon has-text-success">
                                        <i class="fas fa-sign-in-alt"></i>
                                    </div>
                                    <p class="card-title">Dernière connexion</p>
                                    <p class="card-value">
                                        <?= $user_info && $user_info['last_login'] 
                                            ? date('H:i', strtotime($user_info['last_login'])) 
                                            : 'Maintenant' ?>
                                    </p>
                                    <p class="is-size-7">
                                        <?= $user_info && $user_info['last_login'] 
                                            ? date('d/m/Y', strtotime($user_info['last_login'])) 
                                            : date('d/m/Y') ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="column is-3">
                            <div class="card">
                                <div class="card-content has-text-centered">
                                    <div class="card-icon has-text-warning">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <p class="card-title">Statut</p>
                                    <p class="card-value">Actif</p>
                                    <p class="is-size-7">Session sécurisée</p>
                                </div>
                            </div>
                        </div>
                        <div class="column is-3">
                            <div class="card">
                                <div class="card-content has-text-centered">
                                    <div class="card-icon has-text-primary">
                                        <i class="fas fa-bell"></i>
                                    </div>
                                    <p class="card-title">Notifications</p>
                                    <p class="card-value">0</p>
                                    <p class="is-size-7">Aucune alerte</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info supplémentaire -->
                    <div class="mt-5 has-text-centered">
                        <div class="notification is-dark" style="background: rgba(0,0,0,0.3); border-left: 4px solid rgba(255, 255, 255, 0.3);">
                            <p style="color: rgba(255, 255, 255, 0.95);">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Conseil de sécurité :</strong> Déconnectez-vous toujours lorsque vous avez terminé, surtout sur des ordinateurs partagés.
                            </p>
                            <p class="mt-2" style="color: rgba(255, 255, 255, 0.8); font-size: 0.9rem;">
                                <i class="fas fa-clock mr-1"></i>
                                Connexion établie le <?= date('d/m/Y à H:i:s') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Footer -->
    <footer class="footer has-background-link-light">
        <div class="content has-text-centered">
            <p>
                <strong>Système d'authentification sécurisé</strong> - Développé avec PHP, MySQL et Bulma CSS
            </p>
            <p class="mt-2">
                © <?= date('Y') ?> MonSite - Tous droits réservés | 
                <a href="#" style="color: rgba(255,255,255,0.8);">Politique de confidentialité</a> | 
                <a href="#" style="color: rgba(255,255,255,0.8);">Conditions d'utilisation</a>
            </p>
        </div>
    </footer>

    <!-- Font Awesome pour les icônes -->
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <!-- Script pour le dropdown -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion du dropdown
            var dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(function(dropdown) {
                dropdown.addEventListener('click', function(event) {
                    event.stopPropagation();
                    dropdown.classList.toggle('is-active');
                });
            });

            // Fermer les dropdowns en cliquant ailleurs
            document.addEventListener('click', function(event) {
                dropdowns.forEach(function(dropdown) {
                    if (!dropdown.contains(event.target)) {
                        dropdown.classList.remove('is-active');
                    }
                });
            });

            // Auto-déconnexion après 30 minutes
            let idleTime = 0;
            const idleInterval = setInterval(timerIncrement, 60000); // 1 minute
            
            function timerIncrement() {
                idleTime++;
                if (idleTime > 30) { // 30 minutes
                    alert('Vous allez être déconnecté pour raison de sécurité.');
                    window.location.href = 'logout.php';
                }
            }
            
            // Réinitialiser le timer d'inactivité
            function resetIdleTime() {
                idleTime = 0;
            }
            
            // Événements de réinitialisation
            ['mousemove', 'keypress', 'click', 'scroll'].forEach(function(event) {
                document.addEventListener(event, resetIdleTime);
            });
        });
    </script>
</body>
</html>