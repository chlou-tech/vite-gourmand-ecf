<?php

require_once __DIR__ . '/../models/Commande.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../helpers/auth.php';

class CommandeController
{
    private $pdo;
    private $commandeModel;
    private $menuModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->commandeModel = new Commande($pdo);
        $this->menuModel = new Menu($pdo);
    }

    // Création d’une commande (utilisateur connecté)
    public function create()
    {
        requireMinRole(1);

        $menus = $this->menuModel->getAll();
        $errors = [];

        // Valeurs affichées dans le formulaire (menu pré-sélectionné via ?id_menu=)
        $old = [
            'id_menu'           => $_GET['id_menu'] ?? '',
            'date_prestation'   => '',
            'heure_livraison'   => '',
            'adresse_livraison' => '',
            'nb_personnes'      => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $old = [
                'id_menu'           => $_POST['id_menu'] ?? '',
                'date_prestation'   => $_POST['date_prestation'] ?? '',
                'heure_livraison'   => $_POST['heure_livraison'] ?? '',
                'adresse_livraison' => trim($_POST['adresse_livraison'] ?? ''),
                'nb_personnes'      => $_POST['nb_personnes'] ?? ''
            ];

            $errors = $this->validateOrder($old, $menu, $nbPersonnes);

            if (empty($errors)) {
                if ($this->placeOrder($menu, $nbPersonnes, $old)) {
                    header('Location: /?page=mes-commandes');
                    exit;
                }
                $errors[] = "Ce menu n'est plus disponible (stock épuisé).";
            }
        }

        require __DIR__ . '/../views/commandes/create.php';
    }

    // Commandes de l'utilisateur
    public function mesCommandes()
    {
        requireLogin();

        $commandes = $this->commandeModel->getByUser($_SESSION['user']['id']);
        require __DIR__ . '/../views/commandes/mes_commandes.php';
    }

    // Toutes les commandes (employé + admin)
    public function all()
    {
        requireMinRole(2);

        $commandes = $this->commandeModel->getAll();
        require __DIR__ . '/../views/commandes/all.php';
    }

    // Changement de statut par un employé ou un admin
    public function updateStatut()
    {
        requireMinRole(2);
        requirePost();

        $id = (int) ($_POST['id'] ?? 0);
        $statut = $_POST['statut'] ?? null;

        $statutsAutorises = [
            'en_attente',
            'validee',
            'en_preparation',
            'livree',
            'annulee'
        ];

        $commande = $id > 0 ? $this->commandeModel->getById($id) : false;

        if (!$commande) {
            http_response_code(404);
            echo "Commande introuvable";
            exit;
        }

        if (!in_array($statut, $statutsAutorises, true)) {
            echo "Statut invalide";
            exit;
        }

        if ($commande['statut'] === 'annulee') {
            echo "Une commande annulée ne peut plus être modifiée.";
            exit;
        }

        if ($statut === 'annulee') {
            $this->cancelOrder($commande);
        } else {
            $this->commandeModel->updateStatut($id, $statut);
        }

        header('Location: /?page=all-commandes');
        exit;
    }

    // Annulation par le client (uniquement si la commande est « en attente »)
    public function annuler()
    {
        requireLogin();
        requirePost();

        $id = (int) ($_POST['id'] ?? 0);

        // On ne retrouve la commande que si elle appartient bien à l'utilisateur
        $commande = $id > 0
            ? $this->commandeModel->getByIdForUser($id, $_SESSION['user']['id'])
            : false;

        if ($commande && $commande['statut'] === 'en_attente') {
            $this->cancelOrder($commande);
        }

        header('Location: /?page=mes-commandes');
        exit;
    }

    /**
     * Vérifie les données du formulaire.
     * Remplit $menu et $nbPersonnes (passés par référence) et renvoie la liste des erreurs.
     */
    private function validateOrder(array $form, &$menu, &$nbPersonnes): array
    {
        $errors = [];

        $menu = $this->menuModel->getById((int) $form['id_menu']);
        if (!$menu) {
            $errors[] = "Menu introuvable.";
        }

        $nbPersonnes = filter_var($form['nb_personnes'], FILTER_VALIDATE_INT);
        if ($nbPersonnes === false || $nbPersonnes < 1) {
            $errors[] = "Le nombre de personnes doit être un nombre entier positif.";
        } elseif ($menu && $nbPersonnes < $menu['nb_personnes_min']) {
            $errors[] = "Ce menu demande au minimum " . (int) $menu['nb_personnes_min'] . " personnes.";
        }

        $date = DateTime::createFromFormat('Y-m-d', $form['date_prestation']);
        if (!$date || $date->format('Y-m-d') !== $form['date_prestation']) {
            $errors[] = "La date de prestation est invalide.";
        } elseif ($form['date_prestation'] < date('Y-m-d')) {
            $errors[] = "La date de prestation ne peut pas être dans le passé.";
        }

        if ($form['heure_livraison'] !== '') {
            $heure = DateTime::createFromFormat('H:i', $form['heure_livraison']);
            if (!$heure || $heure->format('H:i') !== $form['heure_livraison']) {
                $errors[] = "L'heure de livraison est invalide.";
            }
        }

        if ($form['adresse_livraison'] === '') {
            $errors[] = "L'adresse de livraison est obligatoire.";
        }

        return $errors;
    }

    /**
     * Enregistre la commande et retire 1 au stock du menu, en une seule transaction.
     * Renvoie false si le stock est épuisé.
     */
    private function placeOrder(array $menu, int $nbPersonnes, array $form): bool
    {
        $this->pdo->beginTransaction();

        try {
            if (!$this->menuModel->decrementStock((int) $menu['id_menu'])) {
                $this->pdo->rollBack();
                return false;
            }

            $this->commandeModel->create([
                'date_prestation'   => $form['date_prestation'],
                'heure_livraison'   => $form['heure_livraison'] !== '' ? $form['heure_livraison'] : null,
                'adresse_livraison' => $form['adresse_livraison'],
                'nb_personnes'      => $nbPersonnes,
                'prix_total'        => round($menu['prix_base'] * $nbPersonnes, 2),
                'prix_livraison'    => 10,
                'id_user'           => $_SESSION['user']['id'],
                'id_menu'           => $menu['id_menu']
            ]);

            $this->pdo->commit();
            return true;

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Annule la commande et remet 1 au stock du menu, en une seule transaction.
     */
    private function cancelOrder(array $commande): void
    {
        $this->pdo->beginTransaction();

        try {
            // cancel() renvoie false si la commande était déjà annulée : pas de double remise en stock
            if ($this->commandeModel->cancel((int) $commande['id_commande'])) {
                $this->menuModel->incrementStock((int) $commande['id_menu']);
            }

            $this->pdo->commit();

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
