<?php
/**
 * ============================================================================
 * Déconnexion
 * ============================================================================
 * Script de déconnexion sécurisée - Détruit la session utilisateur
 */

session_start();
session_unset();
session_destroy();

// Redirection vers la page de connexion
header('Location: src/login.php');
exit();
?>