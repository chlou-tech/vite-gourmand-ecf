<?php
// =============================================================================
// Point d'entrée unique de l'application : toutes les pages passent par ce fichier.
//   1. démarre la session                3. vérifie le jeton CSRF des formulaires
//   2. charge les classes à la demande   4. cherche la page demandée dans la table des routes
// =============================================================================

// --- 1. Session ---------------------------------------------------------------
// Cookie inaccessible au JavaScript (HttpOnly), non envoyé depuis un autre site (SameSite),
// et limité au HTTPS quand le site est servi en HTTPS (Railway transmet l'info via X-Forwarded-Proto).
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', '1'); // refuse un identifiant de session inventé par un tiers
session_start();

// --- 2. Chargement des classes ------------------------------------------------
// Quand le code utilise une classe (ex. AuthController), PHP la cherche dans ces dossiers :
// le fichier doit porter le nom de la classe (AuthController.php).
spl_autoload_register(function (string $classe): void {
    foreach (['controllers', 'models', 'helpers'] as $dossier) {
        $fichier = __DIR__ . '/../app/' . $dossier . '/' . $classe . '.php';

        if (is_file($fichier)) {
            require_once $fichier;
            return;
        }
    }
});

require_once __DIR__ . '/../config/database.php';        // crée la connexion $pdo
require_once __DIR__ . '/../app/helpers/auth.php';       // isLoggedIn(), requireLogin(), requireMinRole()
require_once __DIR__ . '/../app/helpers/csrf.php';       // csrfField(), verifyCsrf(), requirePost()

// --- 3. Sécurité des formulaires ----------------------------------------------
// Toute requête POST doit porter le jeton CSRF (vérification centralisée)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
}

// --- 4. Table des routes ------------------------------------------------------
// Pour ajouter une page : ajouter une ligne ici.
//   'page' (ce qu'on lit dans ?page=...)  =>  [Contrôleur, méthode, rôle minimum]
// Rôle minimum : null = page publique, Role::CLIENT = connecté, Role::EMPLOYE, Role::ADMIN.
$routes = [
    // Accueil et connexion
    'home'     => [HomeController::class, 'index',    null],
    'login'    => [AuthController::class, 'login',    null],
    'register' => [AuthController::class, 'register', null],
    'logout'   => [AuthController::class, 'logout',   null],

    // Menus et plats
    'menus'       => [MenuController::class, 'index',  null],
    'menu'        => [MenuController::class, 'show',   null],
    'menu-create' => [MenuController::class, 'create', Role::EMPLOYE],
    'plats'       => [PlatController::class, 'index',  null],
    'plat-create' => [PlatController::class, 'create', Role::EMPLOYE],

    // Commandes
    'commande-create'        => [CommandeController::class, 'create',       Role::CLIENT],
    'mes-commandes'          => [CommandeController::class, 'mesCommandes', Role::CLIENT],
    'commande-annuler'       => [CommandeController::class, 'annuler',      Role::CLIENT],
    'all-commandes'          => [CommandeController::class, 'all',          Role::EMPLOYE],
    'commande-update-statut' => [CommandeController::class, 'updateStatut', Role::EMPLOYE],

    // Avis
    'avis-create'   => [AvisController::class, 'create',   Role::CLIENT],
    'all-avis'      => [AvisController::class, 'all',      Role::EMPLOYE],
    'avis-validate' => [AvisController::class, 'validate', Role::EMPLOYE],

    // Gestion des utilisateurs et statistiques (administrateur)
    'users'            => [UserController::class,  'index',      Role::ADMIN],
    'user-create'      => [UserController::class,  'create',     Role::ADMIN],
    'user-update-role' => [UserController::class,  'updateRole', Role::ADMIN],
    'user-delete'      => [UserController::class,  'delete',     Role::ADMIN],
    'stats'            => [AdminController::class, 'stats',      Role::ADMIN],

    // Contact
    'contact' => [ContactController::class, 'index', null],
];

// Pages qui affichent seulement une vue (aucun contrôleur) : 'page' => [fichier de vue, rôle minimum]
$vues = [
    'employe'          => ['employe/dashboard.php', Role::EMPLOYE],
    'admin'            => ['admin/index.php',       Role::ADMIN],
    'mentions-legales' => ['mentions-legales.php',  null],
    'cgv'              => ['cgv.php',               null],
];

// --- 5. Routage ---------------------------------------------------------------
$page = $_GET['page'] ?? 'home';

if (!is_string($page)) { // ?page[]=x : valeur invalide
    $page = 'home';
}

// Déjà connecté : inutile d'aller sur login ou register
if (isset($_SESSION['user']) && in_array($page, ['login', 'register'], true)) {
    header('Location: /?page=home');
    exit;
}

if (isset($routes[$page])) {
    [$classe, $methode, $roleMin] = $routes[$page];

    if ($roleMin !== null) {
        requireMinRole($roleMin);
    }

    (new $classe($pdo))->$methode();
    exit;
}

if (isset($vues[$page])) {
    [$fichier, $roleMin] = $vues[$page];

    if ($roleMin !== null) {
        requireMinRole($roleMin);
    }

    require __DIR__ . '/../app/views/' . $fichier;
    exit;
}

// Page inconnue : retour à la connexion
header('Location: /?page=login');
exit;
