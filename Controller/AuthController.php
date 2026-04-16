<?php

class AuthController
{
    private $userRepo;

    public function __construct()
    {
        $this->userRepo = new UserRepository();
    }

    public function showLogin()
    {
        if (isset($_SESSION['user'])) {
            $this->redirectBasedOnRole();
        }
        require __DIR__ . '/../view/index.php';
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifiant = trim($_POST['username'] ?? '');
            $mdp = $_POST['password'] ?? '';

            $user = $this->userRepo->connexionUtilisateur($identifiant, $mdp);

            if ($user) {
                $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
                $_SESSION['user'] = $user;
                $_SESSION['statut'] = isset($user['statut']) ? strtolower(trim($user['statut'])) : '';
                
                $this->redirectBasedOnRole();
            } else {
                $error = 'Identifiant ou mot de passe incorrect.';
                require __DIR__ . '/../view/index.php';
            }
        } else {
            $this->showLogin();
        }
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?action=login_form");
        exit();
    }

    public function showRegister()
    {
        require __DIR__ . '/../view/index-demande.php';
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            // ... autres champs
            
            if ($this->userRepo->emailExiste($email)) {
                $erreur = 'Un compte avec cet e-mail existe déjà.';
                require __DIR__ . '/../view/index-demande.php';
                return;
            }

            $id = $this->userRepo->demandeUtilisateur($nom, $prenom, $_POST['postal'], $_POST['ville'], $email, $_POST['role']);
            
            if ($id && $this->userRepo->creerIdentifiantMdp($id, $nom, $prenom, $password)) {
                $_SESSION['flash_success'] = 'Compte créé. Connectez-vous.';
                header('Location: index.php?action=login_form');
                exit;
            }
        }
        $erreur = "Erreur lors de l'inscription.";
        require __DIR__ . '/../view/index-demande.php';
    }

    private function redirectBasedOnRole()
    {
        if (($_SESSION['statut'] ?? '') === 'admin') {
            header('Location: index.php?action=admin_dashboard');
        } else {
            header('Location: index.php?action=dashboard');
        }
        exit();
    }
}