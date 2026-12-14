<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = "Tous les champs sont obligatoires";
                require_once __DIR__ . '/../views/login.php';
                return;
            }

            $userModel = new User($this->pdo);
            $user = $userModel->findByEmail($email);

            if (!$user || !password_verify($password, $user['mot_de_passe'])) {
                $error = "Identifiants invalides";
                require_once __DIR__ . '/../views/login.php';
                return;
            }

            // Nouvel identifiant de session et nouveau jeton CSRF à la connexion
            session_regenerate_id(true);
            unset($_SESSION['csrf_token']);

            $_SESSION['user'] = [
                'id' => $user['id_user'],
                'email' => $user['email'],
                'role' => $user['id_role']
            ];

            header('Location: /index.php');
            exit;
        }

        require_once __DIR__ . '/../views/login.php';
    }

public function register()
{
    $error = null;
    $old = ['nom' => '', 'prenom' => '', 'email' => ''];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $old = [
            'nom'    => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'email'  => trim($_POST['email'] ?? '')
        ];
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        $error = $this->validateRegistration($old, $password, $passwordConfirm);

        if ($error === null) {
            $userModel = new User($this->pdo);

            if ($userModel->emailExists($old['email'])) {
                $error = "Un compte existe déjà avec cet email";
            } else {
                $userModel->create([
                    'nom' => $old['nom'],
                    'prenom' => $old['prenom'],
                    'email' => $old['email'],
                    'mot_de_passe' => password_hash($password, PASSWORD_DEFAULT)
                ]);

                header('Location: /?page=login');
                exit;
            }
        }
    }

    require __DIR__ . '/../views/register.php';
}

/**
 * Vérifie le formulaire d'inscription.
 * Renvoie le message de la première erreur trouvée, ou null si tout est valide.
 */
private function validateRegistration(array $form, string $password, string $passwordConfirm): ?string
{
    if ($form['nom'] === '' || $form['prenom'] === '' || $form['email'] === '' || $password === '') {
        return "Tous les champs sont obligatoires";
    }

    if (mb_strlen($form['nom']) > 100 || mb_strlen($form['prenom']) > 100) {
        return "Le nom et le prénom ne peuvent pas dépasser 100 caractères";
    }

    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($form['email']) > 150) {
        return "L'adresse email n'est pas valide";
    }

    if ($password !== $passwordConfirm) {
        return "Les mots de passe ne correspondent pas";
    }

    return $this->passwordError($password);
}

/**
 * Règles du mot de passe : 10 caractères minimum, avec une minuscule, une majuscule,
 * un chiffre et un caractère spécial. (Maximum 72 octets : au-delà, le hachage bcrypt ignore la fin.)
 * Renvoie le message d'erreur, ou null si le mot de passe est valide.
 */
private function passwordError(string $password): ?string
{
    if (strlen($password) < 10) {
        return "Le mot de passe doit contenir au moins 10 caractères";
    }

    if (strlen($password) > 72) {
        return "Le mot de passe est trop long (72 caractères maximum)";
    }

    if (!preg_match('/[a-z]/', $password) || !preg_match('/[A-Z]/', $password)
        || !preg_match('/[0-9]/', $password) || !preg_match('/[^a-zA-Z0-9]/', $password)) {
        return "Le mot de passe doit contenir une minuscule, une majuscule, un chiffre et un caractère spécial";
    }

    return null;
}

public function logout()
{
    $_SESSION = [];
    session_destroy();

    header('Location: /?page=login');
    exit;
}
}
