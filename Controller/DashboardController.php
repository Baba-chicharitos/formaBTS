<?php

class DashboardController
{
    private $formationRepo;
    private $userRepo;

    public function __construct()
    {
        $this->formationRepo = new FormationRepository();
        $this->userRepo = new UserRepository();
    }

    // Affiche le tableau de bord utilisateur (Catalogue ou Historique)
    public function index()
    {
        // Vérification de sécurité
        controleAcces();
        
        $view = $_GET['view'] ?? 'catalogue';
        $userFirstName = $_SESSION['user']['prenom'] ?? 'Utilisateur';
        $userId = (int)($_SESSION['id_utilisateur'] ?? 0);
        
        $listeFormations = [];
        $listeHistorique = [];
        $inscritsSet = [];
        $nbFormationsInscrites = 0;
        $errorMessage = null;

        // Récupération des infos d'inscription de l'utilisateur
        if ($userId > 0) {
            $nbFormationsInscrites = $this->userRepo->getUserInscriptionCount($userId);
            $inscritsSet = $this->userRepo->getUserInscritsSet($userId);
        }

        // Chargement des données selon la vue demandée
        if ($view === 'catalogue') {
            $listeFormations = $this->formationRepo->getAllFormations(date('Y'));
        } elseif ($view === 'historique') {
            $listeHistorique = $this->userRepo->getHistoriqueFormationsByUser($userId);
        }

        require __DIR__ . '/../view/dashboard.php';
    }

    // Affiche le tableau de bord administrateur
    public function admin()
    {
        // Vérification droits admin
        controleAccesAdmin();

        $userFirstName = $_SESSION['user']['prenom'] ?? 'Administrateur';
        $userId = (int)($_SESSION['id_utilisateur'] ?? 0);
        
        $listeFormations = $this->formationRepo->getAllFormations(date('Y'));
        
        // Pour l'admin qui veut s'inscrire lui-même
        $inscritsSet = [];
        $nbFormationsInscrites = 0;
        if ($userId > 0) {
            $nbFormationsInscrites = $this->userRepo->getUserInscriptionCount($userId);
            $inscritsSet = $this->userRepo->getUserInscritsSet($userId);
        }

        $errorMessage = null;

        require __DIR__ . '/../view/admin-dashboard.php';
    }
}