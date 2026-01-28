<?php
/**
 * ============================================================================
 * Page de Profil Utilisateur
 * ============================================================================
 * Affiche les informations de l'utilisateur connecté
 */

require_once __DIR__ . '/db.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Récupérer les informations de l'utilisateur
$stmt = $pdo->prepare("SELECT id, username, first_name, email, date_of_birth FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Si l'utilisateur n'existe pas (ne devrait pas arriver ici)
if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Calculer l'âge
$birth_date = new DateTime($user['date_of_birth']);
$today = new DateTime();
$age = $birth_date->diff($today)->y;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - MonSite</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .profile-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }

        .profile-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 40px;
        }

        .profile-info {
            margin-bottom: 25px;
        }

        .info-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 18px;
            color: #555;
            padding: 10px;
            background: #f9f9f9;
            border-left: 4px solid #667eea;
            padding-left: 15px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .button-group .button {
            flex: 1;
            min-width: 150px;
        }

        @media (max-width: 768px) {
            .profile-card {
                padding: 25px;
            }

            .button-group {
                flex-direction: column;
            }

            .button-group .button {
                width: 100%;
            }
        }
    </style>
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
                        <div class="dropdown is-right is-hoverable">
                            <div class="dropdown-trigger">
                                <button class="button is-light" aria-haspopup="true" aria-controls="dropdown-menu">
                                    <span class="icon"><i class="fas fa-user-circle"></i></span>
                                    <span><?= htmlspecialchars($user['username']) ?></span>
                                    <span class="icon is-small"><i class="fas fa-angle-down" aria-hidden="true"></i></span>
                                </button>
                            </div>
                            <div class="dropdown-menu" id="dropdown-menu" role="menu">
                                <div class="dropdown-content">
                                    <a href="profile.php" class="dropdown-item is-active">
                                        <i class="fas fa-user mr-2"></i>
                                        Mon Profil
                                    </a>
                                    <hr class="dropdown-divider">
                                    <a href="../logout.php" class="dropdown-item">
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

    <!-- Contenu Principal -->
    <div class="profile-container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h1 class="title is-4"><?= htmlspecialchars($user['first_name']) ?></h1>
                <p class="subtitle is-6">@<?= htmlspecialchars($user['username']) ?></p>
            </div>

            <div class="profile-info">
                <div class="info-label">Nom d'utilisateur</div>
                <div class="info-value"><?= htmlspecialchars($user['username']) ?></div>
            </div>

            <div class="profile-info">
                <div class="info-label">Prénom</div>
                <div class="info-value"><?= htmlspecialchars($user['first_name']) ?></div>
            </div>

            <div class="profile-info">
                <div class="info-label">Email</div>
                <div class="info-value"><?= htmlspecialchars($user['email']) ?></div>
            </div>

            <div class="profile-info">
                <div class="info-label">Date de Naissance</div>
                <div class="info-value">
                    <?= (new DateTime($user['date_of_birth']))->format('d/m/Y') ?> 
                    <span class="tag is-info ml-2"><?= $age ?> ans</span>
                </div>
            </div>

            <div class="button-group">
                <a href="update.php" class="button is-primary is-medium">
                    <span class="icon"><i class="fas fa-edit"></i></span>
                    <span>Modifier mon profil</span>
                </a>
                <a href="../index.php" class="button is-light is-medium">
                    <span class="icon"><i class="fas fa-arrow-left"></i></span>
                    <span>Retour</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="content has-text-centered">
            <p>
                <strong>Système d'authentification</strong> - Développé avec PHP, MySQL et Bulma
            </p>
            <p class="mt-2">
                © <?= date('Y') ?> MonSite - Tous droits réservés
            </p>
        </div>
    </footer>

    <!-- Font Awesome pour les icônes -->
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
