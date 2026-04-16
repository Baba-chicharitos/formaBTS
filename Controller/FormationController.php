<?php

class FormationController
{
    private $repo;

    public function __construct()
    {
        $this->repo = new FormationRepository();
        controleAccesAdmin();
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->repo->createFormation($_POST);
            header('Location: index.php?action=admin_dashboard');
            exit;
        }
        require __DIR__ . '/../view/form-formation.php';
    }

    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            header('Location: index.php?action=admin_dashboard');
            exit;
        }

        $formation = $this->repo->getFormationById($id);
        if (!$formation) die("Formation introuvable.");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->repo->updateFormation($id, $_POST)) {
                header('Location: index.php?action=admin_dashboard');
                exit;
            }
            $error = "Erreur lors de la modification.";
            $formation = array_merge($formation, $_POST);
        }

        require __DIR__ . '/../view/form-formation.php';
    }

    public function delete()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) $this->repo->deleteFormation($id);
        header('Location: index.php?action=admin_dashboard');
        exit;
    }
}