<?php

/**
 * Protection CSRF.
 *
 * Un « jeton » aléatoire est stocké dans la session et placé dans chaque
 * formulaire. Une requête POST sans le bon jeton est refusée : un site
 * extérieur ne peut pas le connaître, donc il ne peut pas déclencher d'action
 * à la place de l'utilisateur connecté.
 */

// Renvoie le jeton de la session (le crée au besoin)
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Champ caché à mettre dans chaque formulaire POST (appel : csrfField(), voir les vues)
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken()) . '">';
}

// Refuse la requête si le jeton envoyé ne correspond pas à celui de la session
function verifyCsrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';

    if (!is_string($sent) || !hash_equals(csrfToken(), $sent)) {
        http_response_code(403);
        exit("Requête refusée (jeton de sécurité invalide). Rechargez la page précédente puis réessayez.");
    }
}

// À appeler dans une action qui modifie des données : n'accepte que le POST
function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit("Méthode non autorisée.");
    }
}
