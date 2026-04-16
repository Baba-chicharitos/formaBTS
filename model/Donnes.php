<?php

require_once __DIR__ . '/Connexion.php';

class FormationRepository
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnexionBDD();
    }

    /**
     * Récupère toutes les formations pour l'année en cours
     */
    public function getAllFormations($year)
    {
        // Dans la méthode getAllFormations($year)
        $sql = "
            SELECT 
                f.id_formation, f.objectif, f.libelle AS libelleFormation,
                f.Nb_Max_Interv, f.contenu, f.date_limite_inscription,
                f.Cout_Form, f.Id_association,
                s.id_session, s.date_debut, s.date_fin, s.lieu,
                s.nb_places, s.horaire,
                d.id_domaine, d.libelle AS libelleDomaine
            FROM Formation f            -- Majuscule ici
            LEFT JOIN Session s ON f.id_session = s.id_session  -- Majuscule ici
            LEFT JOIN Domaine d ON f.id_domaine = d.id_domaine  -- Majuscule ici
            WHERE YEAR(s.date_debut) = :year
            ORDER BY s.date_debut ASC
        ";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':year', $year, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null; // Ou gérer l'erreur autrement
        }
    }

    public function getFormationById(int $id)
    {
        $sql = "
            SELECT f.*, s.date_debut, s.date_fin, s.lieu, s.nb_places, s.horaire, d.libelle AS libelleDomaine, a.nom_association
            FROM Formation f
            LEFT JOIN Session s ON f.id_session = s.id_session
            LEFT JOIN Domaine d ON f.id_domaine = d.id_domaine
            LEFT JOIN Association a ON f.Id_association = a.id_association
            WHERE f.id_formation = :id
            LIMIT 1
        ";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Crée une session et retourne son id
     */
    private function createSession(array $data): ?int
    {
        $sql = "INSERT INTO Session (date_debut, date_fin, lieu, nb_places, horaire) VALUES (:date_debut, :date_fin, :lieu, :nb_places, :horaire)";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'date_debut' => $data['date_debut'] ?? null,
                'date_fin' => $data['date_fin'] ?? null,
                'lieu' => $data['lieu'] ?? null,
                'nb_places' => $data['nb_places'] ?? 0,
                'horaire' => $data['horaire'] ?? null,
            ]);
            return (int)$this->pdo->lastInsertId();
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Met à jour une session existante
     */
    private function updateSession(int $id_session, array $data): bool
    {
        $sql = "UPDATE Session SET date_debut = :date_debut, date_fin = :date_fin, lieu = :lieu, nb_places = :nb_places, horaire = :horaire WHERE id_session = :id_session";
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                'date_debut' => $data['date_debut'] ?? null,
                'date_fin' => $data['date_fin'] ?? null,
                'lieu' => $data['lieu'] ?? null,
                'nb_places' => $data['nb_places'] ?? 0,
                'horaire' => $data['horaire'] ?? null,
                'id_session' => $id_session,
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function createFormation(array $data)
    {
        // gérer la session si fournie via le formulaire
        $id_session = null;
        if (!empty($data['date_debut']) || !empty($data['date_fin']) || !empty($data['lieu'])) {
            $id_session = $this->createSession($data);
        } elseif (!empty($data['id_session'])) {
            $id_session = (int)$data['id_session'];
        }

        $sql = "INSERT INTO Formation (objectif, libelle, Nb_Max_Interv, contenu, date_limite_inscription, Cout_Form, Id_association, id_session, id_domaine)
                VALUES (:objectif, :libelle, :Nb_Max_Interv, :contenu, :date_limite_inscription, :Cout_Form, :Id_association, :id_session, :id_domaine)";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'objectif' => $data['objectif'] ?? null,
                'libelle' => $data['libelle'] ?? null,
                'Nb_Max_Interv' => $data['Nb_Max_Interv'] ?? 0,
                'contenu' => $data['contenu'] ?? null,
                'date_limite_inscription' => $data['date_limite_inscription'] ?? null,
                'Cout_Form' => $data['Cout_Form'] ?? 0,
                'Id_association' => $data['Id_association'] ?? null,
                'id_session' => $id_session,
                'id_domaine' => $data['id_domaine'] ?? null,
            ]);
            return (int)$this->pdo->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function updateFormation(int $id, array $data)
    {
        // gérer la session: créer ou mettre à jour
        $id_session = !empty($data['id_session']) ? (int)$data['id_session'] : null;
        if ($id_session && (!empty($data['date_debut']) || !empty($data['date_fin']) || !empty($data['lieu']))) {
            $this->updateSession($id_session, $data);
        } elseif (!$id_session && (!empty($data['date_debut']) || !empty($data['date_fin']) || !empty($data['lieu']))) {
            $id_session = $this->createSession($data);
        }

        $sql = "UPDATE Formation SET objectif = :objectif, libelle = :libelle, Nb_Max_Interv = :Nb_Max_Interv, contenu = :contenu,
                date_limite_inscription = :date_limite_inscription, Cout_Form = :Cout_Form, Id_association = :Id_association,
                id_session = :id_session, id_domaine = :id_domaine
                WHERE id_formation = :id";
        try {
            $stmt = $this->pdo->prepare($sql);
            $params = [
                'objectif' => $data['objectif'] ?? null,
                'libelle' => $data['libelle'] ?? null,
                'Nb_Max_Interv' => $data['Nb_Max_Interv'] ?? 0,
                'contenu' => $data['contenu'] ?? null,
                'date_limite_inscription' => $data['date_limite_inscription'] ?? null,
                'Cout_Form' => $data['Cout_Form'] ?? 0,
                'Id_association' => $data['Id_association'] ?? null,
                'id_session' => $id_session,
                'id_domaine' => $data['id_domaine'] ?? null,
                'id' => $id,
            ];
            return $stmt->execute($params);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteFormation(int $id)
    {
        $sql = "DELETE FROM Formation WHERE id_formation = :id";
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }



  


}
