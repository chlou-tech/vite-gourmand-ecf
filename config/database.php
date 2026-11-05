<?php

/**
 * Connexion à la base de données.
 *
 * Les identifiants ne sont JAMAIS écrits dans le code : ils viennent de
 * variables d'environnement (Railway, Docker) ou, en local, du fichier .env.
 */

/**
 * Charge le fichier .env (s'il existe) dans les variables d'environnement.
 * Format attendu : une ligne CLE=valeur. Les lignes vides et # sont ignorées.
 */
function loadEnvFile(string $path): void
{
    if (!is_readable($path)) {
        return;
    }

    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);

        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);

        // Une variable déjà définie (ex. par Railway) reste prioritaire.
        if (getenv($key) === false) {
            putenv($key . '=' . trim($value));
        }
    }
}

/**
 * Lit une variable d'environnement obligatoire.
 */
function requireEnv(string $name): string
{
    $value = getenv($name);

    if ($value === false || $value === '') {
        // Message volontairement générique : on ne détaille rien à l'écran.
        error_log("Variable d'environnement manquante : $name");
        http_response_code(500);
        exit('Erreur de configuration du serveur.');
    }

    return $value;
}

loadEnvFile(__DIR__ . '/../.env');

$host     = requireEnv('DB_HOST');
$dbname   = requireEnv('DB_NAME');
$username = requireEnv('DB_USER');
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : ''; // peut être vide en local

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Le détail technique va dans les logs, pas sur la page vue par le visiteur.
    error_log('Connexion BDD impossible : ' . $e->getMessage());
    http_response_code(500);
    exit('Service momentanément indisponible.');
}
