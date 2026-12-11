<?php

require_once __DIR__ . '/../models/AvisNoSQL.php';
require_once __DIR__ . '/../models/Avis.php';
require_once __DIR__ . '/../models/Commande.php';

class AvisController
{
    private $avisModel;
    private $commandeModel;

    public function __construct($pdo)
    {
        $this->avisModel = new Avis($pdo);
        $this->commandeModel = new Commande($pdo);
    }

    public function create()
    {
        requireLogin();

        $idCommande = (int) ($_GET['id'] ?? 0);

        // La commande doit exister ET appartenir à l'utilisateur connecté
        $commande = $idCommande > 0
            ? $this->commandeModel->getByIdForUser($idCommande, $_SESSION['user']['id'])
            : false;

        if (!$commande) {
            http_response_code(404);
            echo "Commande introuvable";
            exit;
        }

        if ($commande['statut'] !== 'livree') {
            echo "Vous ne pouvez laisser un avis que sur une commande livrée.";
            exit;
        }

        if ($this->avisModel->existsForCommande($idCommande)) {
            echo "Vous avez déjà laissé un avis sur cette commande.";
            exit;
        }

        $error = null;
        $old = ['note' => '', 'commentaire' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $old = [
                'note'        => $_POST['note'] ?? '',
                'commentaire' => trim($_POST['commentaire'] ?? '')
            ];

            $note = filter_var($old['note'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 5]
            ]);

            if ($note === false) {
                $error = "La note doit être comprise entre 1 et 5.";
            } elseif ($old['commentaire'] === '') {
                $error = "Le commentaire est obligatoire.";
            } else {
                $this->avisModel->create([
                    'note'        => $note,
                    'commentaire' => $old['commentaire'],
                    'id_commande' => $idCommande
                ]);

                header('Location: /?page=mes-commandes');
                exit;
            }
        }

        require __DIR__ . '/../views/avis/create.php';
    }

    public function all()
    {
        requireMinRole(2);

        $avis = $this->avisModel->getAll();
        require __DIR__ . '/../views/avis/index.php';
    }

    public function validate()
    {
        requireMinRole(2);
        requirePost();

        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? null;

        if ($id > 0 && in_array($status, ['0', '1'], true)) {
            $this->avisModel->validate($id, $status);
        }

        header('Location: /?page=all-avis');
        exit;
    }

    public function getValidated()
    {
        return $this->avisModel->getValidated();
    }
}
