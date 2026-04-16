<?php
session_start();

// Chargement des modèles et contrôleurs
require_once __DIR__ . '/model/Connexion.php';
require_once __DIR__ . '/model/Donnes.php';
require_once __DIR__ . '/model/ControleUtil.php';

require_once __DIR__ . '/Controller/AuthController.php';
require_once __DIR__ . '/Controller/DashboardController.php';
require_once __DIR__ . '/Controller/FormationController.php';
require_once __DIR__ . '/Controller/ApiController.php';

// Routeur simple
$action = $_GET['action'] ?? 'login_form';

try {
    switch ($action) {
        // --- AUTHENTIFICATION ---
        case 'login_form':
            (new AuthController())->showLogin();
            break;
        case 'login':
            (new AuthController())->login();
            break;
        case 'logout':
            (new AuthController())->logout();
            break;
        case 'register_form':
            (new AuthController())->showRegister();
            break;
        case 'register':
            (new AuthController())->register();
            break;

        // --- DASHBOARD ---
        case 'dashboard':
            (new DashboardController())->index();
            break;
        case 'admin_dashboard':
            (new DashboardController())->admin();
            break;

        // --- GESTION FORMATIONS (ADMIN) ---
        case 'create_formation':
            (new FormationController())->create();
            break;
        case 'edit_formation':
            (new FormationController())->edit();
            break;
        case 'delete_formation':
            (new FormationController())->delete();
            break;

        // --- API (AJAX) ---
        case 'api_get_formation':
            (new ApiController())->getFormation();
            break;
        case 'api_get_prefill':
            (new ApiController())->getInscriptionPrefill();
            break;
        case 'api_submit_inscription':
            (new ApiController())->submitInscription();
            break;
        case 'api_desinscrire':
            (new ApiController())->desinscrire();
            break;

        default:
            // 404 ou redirection par défaut
            header('Location: index.php?action=login_form');
            exit;
    }
} catch (Exception $e) {
    // Gestion globale des erreurs
    echo "Une erreur est survenue : " . htmlspecialchars($e->getMessage());
}