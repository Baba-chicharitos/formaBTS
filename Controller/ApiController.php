<?php

class ApiController
{
    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');
    }

    // Récupère les détails d'une formation (pour la modale)
    public function getFormation()
    {
        $repo = new FormationRepository();
        $id = (int)($_GET['id'] ?? 0);
        
        if ($id <= 0) {
            echo json_encode(['error' => 'Missing id']);
            return;
        }

        $data = $repo->getFormationById($id);
        
        // Mapping pour correspondre à ce que le JS attend (le JS utilise data.domaine, le repo retourne libelleDomaine)
        if ($data) {
            $data['domaine'] = $data['libelleDomaine'] ?? '';
        }

        echo json_encode($data ?: ['error' => 'Not found']);
    }

    // Récupère les infos utilisateur pour pré-remplir le formulaire d'inscription
    public function getInscriptionPrefill()
    {
        if (empty($_SESSION['id_utilisateur'])) {
            echo json_encode(['error' => 'not_authenticated']);
            return;
        }

        $userRepo = new UserRepository();
        $data = $userRepo->getProfilComplet((int)$_SESSION['id_utilisateur']);
        echo json_encode($data);
    }

    // Traite la soumission du formulaire d'inscription
    public function submitInscription()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'METHOD_NOT_ALLOWED']);
            return;
        }

        if (empty($_SESSION['id_utilisateur'])) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'error' => 'NOT_AUTHENTICATED']);
            return;
        }

        $userRepo = new UserRepository();
        $result = $userRepo->traiterInscription((int)$_SESSION['id_utilisateur'], $_POST);
        
        if (!$result['ok']) {
            http_response_code(500);
        }
        echo json_encode($result);
    }

    // Gère la désinscription
    public function desinscrire()
    {
        if (empty($_SESSION['id_utilisateur'])) {
            echo json_encode(['ok' => false, 'error' => 'NOT_AUTHENTICATED']);
            return;
        }

        $formationId = (int)($_POST['idFormation'] ?? 0);
        $userRepo = new UserRepository();
        
        if ($userRepo->desinscrire((int)$_SESSION['id_utilisateur'], $formationId)) {
            echo json_encode(['ok' => true]);
        } else {
            echo json_encode(['ok' => false, 'error' => 'DB_ERROR']);
        }
    }
}