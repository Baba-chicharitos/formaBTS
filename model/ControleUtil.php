<?php
function controleAcces(): void
{
    $user = $_SESSION['user'] ?? null;
    // protection basique : rediriger si non connecté
    if (!$user) {
        header('Location: ../view/index.php');
        exit;
    }
}

function controleAccesAdmin(): void
{

    controleAcces();
    if ($_SESSION['statut'] !== 'admin') {
        // Rediriger vers le dashboard utilisateur existant
        header('Location: ../Controller/dashboard.php');
        exit;
    }
}
