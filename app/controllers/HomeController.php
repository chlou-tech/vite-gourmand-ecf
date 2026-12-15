<?php

class HomeController
{
    private $avisModel;

    public function __construct($pdo)
    {
        $this->avisModel = new Avis($pdo);
    }

    // Page d'accueil : affiche les avis validés
    public function index()
    {
        $avisValides = $this->avisModel->getValidated();

        require __DIR__ . '/../views/home.php';
    }
}
