<?php

require_once __DIR__ . '/../models/User.php';

class UserController
{
    private $userModel;

    public function __construct($pdo)
    {
        $this->userModel = new User($pdo);
    }

    public function index()
    {
        requireMinRole(3);

        $users = $this->userModel->getAll();
        require __DIR__ . '/../views/users/index.php';
    }

    // Changement de rôle (admin uniquement, requête POST)
    public function updateRole()
    {
        requireMinRole(3);
        requirePost();

        $id = (int) ($_POST['id'] ?? 0);
        $role = (int) ($_POST['role'] ?? 0);

        // Un admin ne modifie pas son propre rôle (il pourrait se retirer ses droits par erreur)
        if ($id === (int) $_SESSION['user']['id']) {
            echo "Vous ne pouvez pas modifier votre propre rôle.";
            exit;
        }

        if ($id > 0 && in_array($role, [1, 2, 3], true)) {
            $this->userModel->updateRole($id, $role);
        }

        header('Location: /?page=users');
        exit;
    }

    // Création utilisateur (admin uniquement)
    public function create()
    {
        requireMinRole(3); // admin uniquement

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $passwordHash = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

            $this->userModel->create([
                'nom' => $_POST['nom'],
                'prenom' => $_POST['prenom'],
                'email' => $_POST['email'],
                'mot_de_passe' => $passwordHash,
                'id_role' => $_POST['id_role']
            ]);

            header('Location: /?page=users');
            exit;
        }

        require __DIR__ . '/../views/users/create.php';
    }

    // Suppression d'un compte (admin uniquement, requête POST)
    public function delete()
    {
        requireMinRole(3); // admin uniquement
        requirePost();

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            header('Location: /?page=users');
            exit;
        }

        // Empêcher la suppression de soi-même
        if ($id === (int) $_SESSION['user']['id']) {
            echo "Vous ne pouvez pas supprimer votre propre compte.";
            exit;
        }

        // Empêcher la suppression d'un administrateur
        foreach ($this->userModel->getAll() as $user) {
            if ((int) $user['id_user'] === $id && (int) $user['id_role'] === 3) {
                echo "Impossible de supprimer un administrateur.";
                exit;
            }
        }

        $this->userModel->delete($id);

        header('Location: /?page=users');
        exit;
    }
}
