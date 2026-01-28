<?php
require_once __DIR__ . '/db.php';

$message = '';
$message_class = '';
$form_data = [
    'username' => '',
    'first_name' => '',
    'email' => '',
    'date_of_birth' => ''
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données
    $username = trim($_POST['username']);
    $first_name = trim($_POST['first_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $date_of_birth = $_POST['date_of_birth'];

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
    }

    // Validation du prénom
    if (empty($first_name) || strlen($first_name) < 2) {
        $errors[] = "Le prénom doit contenir au moins 2 caractères.";
    }

    // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Veuillez saisir une adresse email valide.";
    }

    // Validation du mot de passe
    if (strlen($password) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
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
            $errors[] = "Vous devez avoir au moins 13 ans pour vous inscrire.";
        }
    }

    // Si pas d'erreurs, vérifier si l'email existe déjà
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Cet email est déjà utilisé.";
        }
    }

    // Si pas d'erreurs, insérer l'utilisateur
    if (empty($errors)) {
        // Hasher le mot de passe
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insérer l'utilisateur
        $stmt = $pdo->prepare("INSERT INTO users (username, first_name, email, password, date_of_birth) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$username, $first_name, $email, $hashed_password, $date_of_birth])) {
            $message = "Inscription réussie ! Vous pouvez maintenant <a href='login.php'>vous connecter</a>";
            $message_class = 'is-success';
            
            // Réinitialiser le formulaire
            $form_data = [
                'username' => '',
                'first_name' => '',
                'email' => '',
                'date_of_birth' => ''
            ];
        } else {
            $errors[] = "Erreur lors de l'inscription. Veuillez réessayer.";
        }
    }

    // Afficher les erreurs
    if (!empty($errors)) {
        $message = '<ul>';
        foreach ($errors as $error) {
            $message .= "<li>$error</li>";
        }
        $message .= '</ul>';
        $message_class = 'is-danger';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>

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
                        <a class="button is-primary is-light" href="login.php">
                            <strong>Connexion</strong>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="columns is-centered mt-6">
        <div class="column is-2"></div>
                    <!-- FORMULAIRE ÉLARGI -->
                    <div class="column is-7">
                        <div class="box">
                        <h1 class="title has-text-centered mb-6">
                            <i class="fas fa-user-plus mr-2"></i>
                            Créer un compte
                        </h1>
                        <!-- Message d'erreur -->
                        <?php if ($message): ?>
                        <div class="notification <?= $message_class ?>">
                            <?= $message ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST" id="registerForm">
                            <!-- Nom & Prenom -->
                            <div class="field is-horizontal">
                                <label class="field-label">Identification<span class="has-text-danger">*</span></label>
                                <div class="field-body" style="margin-bottom: -20px;">
                                    <div class="field">
                                        <div class="control has-icons-left">
                                            <input class="input" type="text" name="username" placeholder="Prenom..." value="<?= $form_data['username'] ?>" required minlength="3">
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-user"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <div class="control has-icons-left">
                                            <input class="input" type="text" name="first_name" placeholder="Nom de Famille..." value="<?= $form_data['first_name'] ?>" required minlength="2">
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-id-badge"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Email -->
                            <div class="field is-horizontal">
                                <label class="field-label">
                                    Email<span class="has-text-danger">*</span>
                                </label>
                                <div class="field-body" style="margin-bottom: -20px;">
                                    <div class="field">
                                        <div class="control has-icons-left">
                                            <input class="input" type="email" name="email" placeholder="e.g. mamadoudiandiaby064@gmail.com" value="<?= $form_data['email'] ?>" required>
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
                                    Taper le Mot de passe<span class="has-text-danger">*</span>
                                </label>
                                <div class="field-body" style="margin-bottom: -20px;">
                                    <div class="field">
                                        <div class="control has-icons-left">
                                            <input class="input" type="password" name="password" placeholder="********" required minlength="8" id="password">
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                        </div>
                                        <p class="help">Minimum 8 caractères</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Confirmation du mot de passe -->
                            <div class="field is-horizontal">
                                <label class="field-label">
                                    Re-taper mot de passe<span class="has-text-danger">*</span>
                                </label>
                                <div class="field-body" style="margin-bottom: -20px;">
                                    <div class="field">
                                        <div class="control has-icons-left">
                                            <input class="input" type="password" name="confirm_password" placeholder="********" required minlength="8" id="confirm_password">
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                        </div>
                                        <p class="help">Minimum 8 caractères</p>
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
                                            <input class="input" type="date" name="date_of_birth" 
                                                value="<?= $form_data['date_of_birth'] ?>" 
                                                required
                                                id="date_of_birth"
                                                max="2010-01-01">
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-birthday-cake"></i>
                                            </span>
                                        </div>
                                        <p class="help" id="ageInfo"></p>
                                    </div>
                                </div>
                            </div>                             
                            <!-- Bouton d'inscription -->
                            <div class="columns">
                                <div class="column is-one-third"></div>
                                <div class="column is-one-third">
                                        <div class="control">
                                            <button class="button is-primary is-fullwidth is-medium" type="submit">
                                                <i class="fas fa-user-plus mr-2"></i>
                                                <strong>S'inscrire</strong>
                                            </button>
                                        </div>
                                </div>

                            </div>

                            <div class="has-text-centered">
                                <p>Déjà inscrit ? <a href="login.php">Connectez-vous</a></p>
                            </div>
                        </form>
                    </div>
                    </div>
        <div class="column is-2"></div>         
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
                if (confirmPassword.value === '') {
                    passwordMatch.textContent = '';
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
            
            // Calcul initial si une date existe déjà
            if (dateOfBirth.value) {
                calculateAge();
            }
            
            // Définir la date maximale
            dateOfBirth.max = '2010-12-31';
            
            // Validation du formulaire côté client
            document.getElementById('registerForm').addEventListener('submit', function(e) {
                const today = new Date();
                const maxDate = new Date('2010-12-31');
                const selectedDate = new Date(dateOfBirth.value);
                
                if (selectedDate > maxDate) {
                    e.preventDefault();
                    alert('La date de naissance ne doit pas être postérieure au 31 décembre 2010.');
                    dateOfBirth.focus();
                    return false;
                }
                
                if (password.value !== confirmPassword.value) {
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