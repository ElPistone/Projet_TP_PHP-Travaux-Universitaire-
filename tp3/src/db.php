<?php
/**
 * ============================================================================
 * Configuration de la base de données
 * ============================================================================
 * Fichier de configuration pour la connexion à la base de données MySQL
 */

session_start();

// ============================================================================
// CONFIGURATION BASE DE DONNÉES
// ============================================================================
define('DB_HOST', '127.0.0.1:3310');
define('DB_NAME', 'users');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ============================================================================
// CONNEXION PDO
// ============================================================================
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    
    // Test de connexion
    $pdo->query('SELECT 1');
    
} catch (PDOException $e) {
    $error_message = "<div class='container mt-6'>";
    $error_message .= "<div class='box has-background-danger-light'>";
    $error_message .= "<h1 class='title is-3 has-text-danger'>";
    $error_message .= "<i class='fas fa-exclamation-circle mr-2'></i>";
    $error_message .= "Erreur de connexion à la base de données";
    $error_message .= "</h1>";
    $error_message .= "<p class='mb-4'>" . htmlspecialchars($e->getMessage()) . "</p>";
    $error_message .= "<div class='content'>";
    $error_message .= "<p><strong>Veuillez vérifier :</strong></p>";
    $error_message .= "<ul>";
    $error_message .= "<li>MySQL est démarré (XAMPP/WAMP)</li>";
    $error_message .= "<li>Le port 3306 est accessible</li>";
    $error_message .= "<li>Les identifiants sont corrects</li>";
    $error_message .= "<li>La base de données 'users' existe</li>";
    $error_message .= "</ul>";
    $error_message .= "</div>";
    $error_message .= "</div>";
    $error_message .= "</div>";
    
    die($error_message);
}
?>