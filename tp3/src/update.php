<?php
/**
 * ============================================================================
 * Page de Modification du Profil Utilisateur
 * ============================================================================
 * Permet à l'utilisateur de modifier ses informations
 */

require_once __DIR__ . '/db.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Récupérer les informations actuelles de l'utilisateur
$stmt = $pdo->prepare("SELECT id, username, first_name, email, date_of_birth FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Si l'utilisateur n'existe pas
if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit();
}

$message = '';
$message_class = '';
$form_data = [
    'username' => $user['username'],
    'first_name' => $user['first_name'],
    'email' => $user['email'],
    'date_of_birth' => $user['date_of_birth']
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données
    $username = trim($_POST['username']);
    $first_name = trim($_POST['first_name']);
    $email = trim($_POST['email']);
    $date_of_birth = $_POST['date_of_birth'];
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Garder les données en cas d'erreur
    $form_data = [
        'username' => htmlspecialchars($username),
        'first_name' => htmlspecialchars($first_name),
        'email' => htmlspecialchars($email),
        'date_of_birth' => htmlspecialchars($date_of_birth)
    ];

    // Validation des champs
    $errors = [];

    // Validation du nom d'utilisateur
    if (empty($username) || strlen($username) < 3) {
        $errors[] = "Le nom d'utilisateur doit contenir au moins 3 caractères.";
    } else if ($username !== $user['username']) {
        // Vérifier si le nouveau username existe déjà
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->execute([$username, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $errors[] = "Ce nom d'utilisateur est déjà utilisé.";
        }
    }

    // Validation du prénom
    if (empty($first_name) || strlen($first_name) < 2) {
        $errors[] = "Le prénom doit contenir au moins 2 caractères.";
    }

    // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Veuillez saisir une adresse email valide.";
    } else if ($email !== $user['email']) {
        // Vérifier si le nouvel email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $errors[] = "Cet email est déjà utilisé.";
        }
    }

    // Validation de la date de naissance
    if (empty($date_of_birth)) {
        $errors[] = "Veuillez saisir votre date de naissance.";
    } else {
        $birth_date = new DateTime($date_of_birth);
        $max_date = new DateTime('2010-12-31');
        $min_date = new DateTime('1900-01-01');
        
        if ($birth_date > $max_date) {
            $errors[] = "La date de naissance ne doit pas être postérieure au 31 décembre 2010.";
        }
        
        if ($birth_date < $min_date) {
            $errors[] = "La date de naissance ne doit pas être antérieure au 1er janvier 1900.";
        }
        
        $age = $birth_date->diff(new DateTime())->y;
        if ($age < 13) {
            $errors[] = "Vous devez avoir au moins 13 ans.";
        }
    }

    // Validation du mot de passe (optionnel)
    if (!empty($password) || !empty($confirm_password)) {
        if (strlen($password) < 8) {
            $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
        }

        if ($password !== $confirm_password) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }
    }

    // Si pas d'erreurs, mettre à jour l'utilisateur
    if (empty($errors)) {
        try {
            if (!empty($password)) {
                // Mettre à jour avec le mot de passe
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET username = ?, first_name = ?, email = ?, date_of_birth = ?, password = ? WHERE id = ?");
                $stmt->execute([$username, $first_name, $email, $date_of_birth, $hashed_password, $_SESSION['user_id']]);
            } else {
                // Mettre à jour sans le mot de passe
                $stmt = $pdo->prepare("UPDATE users SET username = ?, first_name = ?, email = ?, date_of_birth = ? WHERE id = ?");
                $stmt->execute([$username, $first_name, $email, $date_of_birth, $_SESSION['user_id']]);
            }

            $message = "Profil mis à jour avec succès !";
            $message_class = 'is-success';

            // Mettre à jour les données affichées
            $form_data = [
                'username' => htmlspecialchars($username),
                'first_name' => htmlspecialchars($first_name),
                'email' => htmlspecialchars($email),
                'date_of_birth' => htmlspecialchars($date_of_birth)
            ];

            // Mettre à jour la session si le username a changé
            if ($username !== $user['username']) {
                $_SESSION['username'] = $username;
            }

        } catch (Exception $e) {
            $message = "Erreur lors de la mise à jour du profil.";
            $message_class = 'is-danger';
        }
    } else {
        $message_class = 'is-danger';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon Profil - MonSite</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .update-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .update-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .update-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }

        .update-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
        }

        .message-container {
            margin-bottom: 20px;
        }

        .field-label {
            font-weight: 600;
            color: #333;
        }

        .input:focus,
        .textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.125em rgba(102, 126, 234, 0.25);
        }

        .help {
            font-size: 13px;
            color: #999;
            margin-top: 5px;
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

        .error-messages {
            background-color: #fee;
            border-left: 4px solid #f14668;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error-messages ul {
            list-style-position: inside;
            color: #f14668;
        }

        .error-messages li {
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .update-card {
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
                                    <a href="profile.php" class="dropdown-item">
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
    <div class="update-page">
        <div class="update-container">
            <div class="update-card">
                <div class="update-header">
                    <h1 class="title is-4">
                        <i class="fas fa-edit mr-2"></i>
                        Modifier mon Profil
                    </h1>
                    <p class="subtitle is-6">Mettez à jour vos informations</p>
                </div>

                <!-- Messages d'erreur -->
                <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Message de succès -->
                <?php if ($message && $message_class === 'is-success'): ?>
                    <div class="message is-success">
                        <div class="message-body">
                            <i class="fas fa-check-circle mr-2"></i>
                            <?= htmlspecialchars($message) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Formulaire de modification -->
                <form method="POST" id="updateForm" novalidate>
                    <!-- Nom d'utilisateur -->
                    <div class="field is-horizontal">
                        <label class="field-label">
                            Nom d'utilisateur<span class="has-text-danger">*</span>
                        </label>
                        <div class="field-body" style="margin-bottom: -20px;">
                            <div class="field">
                                <div class="control has-icons-left">
                                    <input class="input" type="text" name="username" placeholder="e.g. john_doe" value="<?= $form_data['username'] ?>" required minlength="3">
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-user"></i>
                                    </span>
                                </div>
                                <p class="help">Minimum 3 caractères</p>
                            </div>
                        </div>
                    </div>

                    <!-- Prénom -->
                    <div class="field is-horizontal">
                        <label class="field-label">
                            Prénom<span class="has-text-danger">*</span>
                        </label>
                        <div class="field-body" style="margin-bottom: -20px;">
                            <div class="field">
                                <div class="control has-icons-left">
                                    <input class="input" type="text" name="first_name" placeholder="e.g. Jean" value="<?= $form_data['first_name'] ?>" required minlength="2">
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-user-circle"></i>
                                    </span>
                                </div>
                                <p class="help">Minimum 2 caractères</p>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="field is-horizontal">
                        <label class="field-label">
                            Email<span class="has-text-danger">*</span>
                        </label>
                        <div class="field-body" style="margin-bottom: -20px;">
                            <div class="field" >
                                <div class="control has-icons-left">
                                    <input class="input" type="email" name="email" placeholder="e.g. jean@example.com" value="<?= $form_data['email'] ?>" required>
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Date de naissance -->
                    <div class="field is-horizontal">
                        <label class="field-label">
                            Date de Naissance<span class="has-text-danger">*</span>
                        </label>
                        <div class="field-body" style="margin-bottom: -20px;">
                            <div class="field">
                                <div class="control has-icons-left">
                                    <input class="input" type="date" name="date_of_birth" value="<?= $form_data['date_of_birth'] ?>" required max="2010-01-01" id="date_of_birth">
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-birthday-cake"></i>
                                    </span>
                                </div>
                                <p class="help" id="ageInfo"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Mot de passe (optionnel) -->
                    <div class="field is-horizontal">
                        <label class="field-label">
                            Nouveau mot de passe <span class="has-text-grey">(optionnel)</span>
                        </label>
                        <div class="field-body" style="margin-bottom: -20px;">
                            <div class="field">
                                <div class="control has-icons-left">
                                    <input class="input" type="password" name="password" placeholder="Laisser vide pour conserver l'actuel" minlength="8" id="password">
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                </div>
                                <p class="help">Minimum 8 caractères (ou laisser vide)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Confirmation du mot de passe -->
                    <div class="field is-horizontal">
                        <label class="field-label">
                            Confirmer le mot de passe <span class="has-text-grey">(optionnel)</span>
                        </label>
                        <div class="field-body" style="margin-bottom: -20px;">
                            <div class="field">
                                <div class="control has-icons-left">
                                    <input class="input" type="password" name="confirm_password" placeholder="Confirmer le nouveau mot de passe" minlength="8" id="confirm_password">
                                    <span class="icon is-small is-left">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                </div>
                                <p class="help" id="passwordMatch"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="columns">
                        <div class="column is-2"></div>
                            <div class="column is-3">
                                    <button class="button is-primary is-medium ml-3" type="submit">
                                        <span class="icon"><i class="fas fa-save"></i></span>
                                        <span>Enregistrer</span>
                                    </button>
                            </div>
                            <div class="column is-2"></div>
                            <div class="column is-3">
                                <a href="profile.php" class="button is-danger is-medium">
                                    <span class="icon"><i class="fas fa-times"></i></span>
                                    <span>Annuler</span>
                                </a>
                            </div>
                            <div class="column is-2"></div>
                        </div>
                    </div>
                </form>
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

    <!-- Script de validation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            const dateOfBirth = document.getElementById('date_of_birth');
            const passwordMatch = document.getElementById('passwordMatch');
            const ageInfo = document.getElementById('ageInfo');

            // Validation en temps réel de la correspondance des mots de passe
            function validatePassword() {
                if (password.value === '' && confirmPassword.value === '') {
                    passwordMatch.textContent = '';
                    return;
                }
                
                if (password.value === '' || confirmPassword.value === '') {
                    passwordMatch.textContent = '⚠️ Remplissez les deux champs ou laissez-les vides';
                    passwordMatch.style.color = 'orange';
                    return;
                }
                
                if (password.value === confirmPassword.value) {
                    passwordMatch.textContent = '✓ Les mots de passe correspondent';
                    passwordMatch.style.color = 'green';
                } else {
                    passwordMatch.textContent = '✗ Les mots de passe ne correspondent pas';
                    passwordMatch.style.color = 'red';
                }
            }

            // Calcul de l'âge en temps réel
            function calculateAge() {
                if (!dateOfBirth.value) return;
                
                const birthDate = new Date(dateOfBirth.value);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                
                if (birthDate > new Date('2010-12-31')) {
                    ageInfo.textContent = '❌ La date de naissance ne doit pas être après 2010';
                    ageInfo.style.color = 'red';
                } else if (age < 13) {
                    ageInfo.textContent = '⚠️ Vous devez avoir au moins 13 ans';
                    ageInfo.style.color = 'orange';
                } else {
                    ageInfo.textContent = `✓ Âge: ${age} ans`;
                    ageInfo.style.color = 'green';
                }
            }

            // Événements
            confirmPassword.addEventListener('input', validatePassword);
            password.addEventListener('input', validatePassword);
            dateOfBirth.addEventListener('change', calculateAge);
            
            // Calcul initial
            if (dateOfBirth.value) {
                calculateAge();
            }
            
            // Définir la date maximale
            dateOfBirth.max = '2010-12-31';
            
            // Validation du formulaire côté client
            document.getElementById('updateForm').addEventListener('submit', function(e) {
                const selectedDate = new Date(dateOfBirth.value);
                const maxDate = new Date('2010-12-31');
                
                if (selectedDate > maxDate) {
                    e.preventDefault();
                    alert('La date de naissance ne doit pas être postérieure au 31 décembre 2010.');
                    dateOfBirth.focus();
                    return false;
                }

                // Si un mot de passe est saisi, vérifier qu'ils correspondent
                if (password.value !== '' && password.value !== confirmPassword.value) {
                    e.preventDefault();
                    alert('Les mots de passe ne correspondent pas.');
                    confirmPassword.focus();
                    return false;
                }
                
                return true;
            });
        });
    </script>
</body>
</html>
