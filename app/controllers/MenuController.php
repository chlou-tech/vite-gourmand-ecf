<?php

require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Plat.php';
require_once __DIR__ . '/../models/Allergene.php';

class MenuController
{
    private $menuModel;
    private $platModel;
    private $allergeneModel;

    public function __construct($pdo)
    {
        $this->menuModel = new Menu($pdo);
        $this->platModel = new Plat($pdo);
        $this->allergeneModel = new Allergene($pdo);
    }

    // Liste des menus
    public function index()
    {
        $filters = [
            'prixMax' => $_GET['prixMax'] ?? null,
            'theme' => $_GET['theme'] ?? null,
            'regime' => $_GET['regime'] ?? null,
            'nbPersonnes' => $_GET['nbPersonnes'] ?? null
        ];

        $menus = $this->menuModel->getFiltered($filters);

        // Appel AJAX des filtres : on renvoie seulement la liste
        if (isset($_GET['ajax'])) {
            require __DIR__ . '/../views/menus/_list.php';
            exit;
        }

        // affichage normal
        require __DIR__ . '/../views/menus/index.php';
    }

    // Détail d’un menu
    public function show()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $menu = $id > 0 ? $this->menuModel->getById($id) : false;

        if (!$menu) {
            http_response_code(404);
            echo "Menu introuvable";
            return;
        }

        // Plats du menu, avec leurs allergènes
        $plats = $this->platModel->getByMenu($id);

        foreach ($plats as &$plat) {
            $plat['allergenes'] = $this->allergeneModel->getByPlat($plat['id_plat']);
        }
        unset($plat); // évite que la référence « fuie » dans la vue

        require __DIR__ . '/../views/menus/show.php';
    }

    // Création (admin)
    public function create()
    {
        requireMinRole(Role::EMPLOYE); // admin + employé

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->menuModel->create($_POST);
            header('Location: /?page=menus');
            exit;
        }

        require __DIR__ . '/../views/menus/create.php';
    }

}
