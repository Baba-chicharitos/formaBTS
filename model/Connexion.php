<?php

function getConnexionBDD(): PDO
{
    $host = 'localhost';
    $db   = 'formation';
    $user = 'root';
    $pass = '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}




function connexionUtilisateur(PDO $pdo, string $identifiant, string $mdp): ?array
{
    try {
        $stmt = $pdo->prepare('
            SELECT c.id_utilisateur, c.username, c.password_hash, s.nom, s.prenom, s.statut
            FROM Login c
            JOIN Utilisateur s ON c.id_utilisateur = s.id_utilisateur
            WHERE c.username = :identifiant
            LIMIT 1
            ');
        $stmt->execute(['identifiant' => $identifiant]);
        $user = $stmt->fetch();

        if ($user && password_verify($mdp, $user['password_hash'])) {
            unset($user['password_hash']);
            return $user;
        }
        return null;
    } catch (\PDOException $e) {
        error_log('connexionUtilisateur PDO error: ' . $e->getMessage());
        return null;
    }
}

function demandeUtilisateur(PDO $pdo, string $nom, string $prenom, string $CP, string $ville, string $email, string $role): int|false
{
    $request = "INSERT INTO Utilisateur (nom, prenom, CP, ville, email, statut) VALUES (:nom, :prenom, :CP, :ville, :email, :role)";
    try {
        $stmt = $pdo->prepare($request);
        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'CP' => $CP,
            'ville' => $ville,
            'email' => $email,
            'role' => $role
        ]);
        return (int)$pdo->lastInsertId();
    } catch (\PDOException $e) {
        error_log('demandeUtilisateur PDO error: ' . $e->getMessage());
        return false;
    }
}

/**
 * Retourne true si l'identifiant existe déjà.
 */
function identifiantExiste(PDO $pdo, string $identifiant): bool
{
    $stmt = $pdo->prepare('SELECT 1 FROM Login WHERE username = :identifiant LIMIT 1');
    $stmt->execute(['identifiant' => $identifiant]);
    return (bool)$stmt->fetchColumn();
}

/**
 * Crée identifiant unique et enregistre la connexion pour un id_Stagiaire donné.
 * $plainPassword : mot de passe en clair (sera hashé ici).
 */
function creerIdentifiantMdp(PDO $pdo, int $id_Stagiaire, string $nom, string $prenom, string $plainPassword): bool
{
    try {
        $prenomNorm = strtolower(trim($prenom));
        $nomNorm = strtolower(trim($nom));
        $base = $nomNorm . '.' . substr($prenomNorm, 0, 1);

        // assurer unicité en ajoutant un suffixe numérique si besoin
        $identifiant = $base;
        $suffix = 1;
        while (identifiantExiste($pdo, $identifiant)) {
            $identifiant = $base . $suffix;
            $suffix++;
        }

        // Hasher le mot de passe
        $hashedMdp = password_hash($plainPassword, PASSWORD_BCRYPT);

        // Insérer dans la table Login
        $insertStmt = $pdo->prepare('INSERT INTO Login (id_utilisateur, username, password_hash) VALUES (:id_Stagiaire, :identifiant, :mdp)');
        $insertStmt->execute([
            'id_Stagiaire' => $id_Stagiaire,
            'identifiant' => $identifiant,
            'mdp' => $hashedMdp
        ]);

        return true;
    } catch (\PDOException $e) {
        error_log('creerIdentifiantMdp PDO error: ' . $e->getMessage());
        return false;
    }
}

class UserRepository
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnexionBDD();
    }

    // Vérifie les identifiants pour la connexion
    public function connexionUtilisateur(string $identifiant, string $mdp): ?array
    {
        return connexionUtilisateur($this->pdo, $identifiant, $mdp);
    }

    // Enregistre une demande de création de compte
    public function demandeUtilisateur(string $nom, string $prenom, string $CP, string $ville, string $email, string $role): int|false
    {
        return demandeUtilisateur($this->pdo, $nom, $prenom, $CP, $ville, $email, $role);
    }

    // Vérifie si un email est déjà utilisé
    public function emailExiste(string $email): bool
    {
        $stmt = $this->pdo->prepare('SELECT id_utilisateur FROM Utilisateur WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return (bool)$stmt->fetch();
    }

    // Crée le login et mot de passe pour un utilisateur validé
    public function creerIdentifiantMdp(int $id_Stagiaire, string $nom, string $prenom, string $plainPassword): bool
    {
        return creerIdentifiantMdp($this->pdo, $id_Stagiaire, $nom, $prenom, $plainPassword);
    }

    // Compte le nombre de formations où l'utilisateur est inscrit
    public function getUserInscriptionCount(int $userId): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM Inscrit WHERE id_utilisateur = :userId");
        $stmt->execute(['userId' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    // Récupère la liste des ID de formations où l'utilisateur est inscrit (pour vérifier rapidement)
    public function getUserInscritsSet(int $userId): array
    {
        $stmt = $this->pdo->prepare("SELECT id_formation FROM Inscrit WHERE id_utilisateur = :userId");
        $stmt->execute(['userId' => $userId]);
        $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return array_flip(array_map('intval', $ids));
    }

    // Récupère l'historique complet des formations d'un utilisateur
    public function getHistoriqueFormationsByUser(int $userId): array
    {
        $sql = "SELECT f.*, f.libelle AS libelleFormation, s.date_debut, s.date_fin, s.lieu, d.libelle AS libelleDomaine
                FROM Inscrit i
                JOIN Formation f ON i.id_formation = f.id_formation
                JOIN Session s ON f.id_session = s.id_session
                LEFT JOIN Domaine d ON f.id_domaine = d.id_domaine
                WHERE i.id_utilisateur = :userId
                ORDER BY s.date_debut DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['userId' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupère toutes les infos du profil (utilisateur + association + interlocuteur) pour le pré-remplissage
    public function getProfilComplet(int $userId): array
    {
        $sql = "SELECT
                  u.nom, u.prenom, u.CP, u.ville, u.email, u.statut, u.Fonction,
                  u.id_association, u.numUnicom, u.adresseComp,
                  a.nom_association,
                  ai.courriel AS interlocuteur_courriel,
                  ai.tel      AS interlocuteur_tel,
                  ai.fax      AS interlocuteur_fax
                FROM Utilisateur u
                LEFT JOIN Association a ON a.id_association = u.id_association
                LEFT JOIN Asso_Interlocuteur ai ON ai.id_association = u.id_association
                WHERE u.id_utilisateur = :userId
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['userId' => $userId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: [];
    }

    // Supprime une inscription
    public function desinscrire(int $userId, int $formationId): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM Inscrit WHERE id_utilisateur = :userId AND id_formation = :formationId");
        return $stmt->execute(['userId' => $userId, 'formationId' => $formationId]);
    }

    // Gère l'inscription : mise à jour profil + association + ajout dans la table Inscrit
    public function traiterInscription(int $userId, array $data): array
    {
        try {
            $this->pdo->beginTransaction();

            // 1. Récupérer l'association de l'utilisateur
            $stmt = $this->pdo->prepare("SELECT id_association FROM Utilisateur WHERE id_utilisateur = :id LIMIT 1");
            $stmt->execute([':id' => $userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row || empty($row['id_association'])) {
                throw new Exception('USER_ASSOCIATION_NOT_FOUND');
            }
            $idAssociation = (int) $row['id_association'];

            // 2. Mise à jour Utilisateur
            $nom = null; $prenom = null;
            if (!empty($data['stagiaireNomPrenom'])) {
                $parts = preg_split('/\s+/', trim($data['stagiaireNomPrenom']), 2);
                $nom = $parts[0] ?? null;
                $prenom = $parts[1] ?? null;
            }

            $sqlUser = "UPDATE Utilisateur SET
                nom = COALESCE(:nom, nom),
                prenom = COALESCE(:prenom, prenom),
                email = COALESCE(:email, email),
                CP = COALESCE(:cp, CP),
                ville = COALESCE(:ville, ville),
                statut = COALESCE(:statut, statut),
                Fonction = COALESCE(:fonction, Fonction),
                numUnicom = COALESCE(:numUnicom, numUnicom),
                adresseComp = COALESCE(:adresseComp, adresseComp)
                WHERE id_utilisateur = :userId";

            $stmtUser = $this->pdo->prepare($sqlUser);
            $stmtUser->execute([
                ':nom' => $nom, ':prenom' => $prenom,
                ':email' => $data['stagiaireEmail'] ?? null,
                ':cp' => $data['stagiaireCp'] ?? null,
                ':ville' => $data['stagiaireVille'] ?? null,
                ':statut' => $data['stagiaireStatut'] ?? null,
                ':fonction' => $data['stagiaireFonction'] ?? null,
                ':numUnicom' => $data['numeroIcom'] ?? null,
                ':adresseComp' => $data['stagiaireAdresse'] ?? null,
                ':userId' => $userId,
            ]);

            // 3. Mise à jour Association
            if (!empty($data['nomAssociation'])) {
                $stmtAsso = $this->pdo->prepare("UPDATE Association SET nom_association = :nom WHERE id_association = :id");
                $stmtAsso->execute([':nom' => $data['nomAssociation'], ':id' => $idAssociation]);
            }

            // 4. Inscription
            $idFormation = (int) ($data['idFormation'] ?? 0);
            $status = 'INSERTED';
            if ($idFormation > 0) {
                $check = $this->pdo->prepare("SELECT 1 FROM Inscrit WHERE id_utilisateur = :u AND id_formation = :f");
                $check->execute([':u' => $userId, ':f' => $idFormation]);
                if ($check->fetch()) {
                    $status = 'ALREADY_REGISTERED';
                } else {
                    $ins = $this->pdo->prepare("INSERT INTO Inscrit (id_utilisateur, id_formation, date_inscription, valide) VALUES (:u, :f, CURDATE(), 0)");
                    $ins->execute([':u' => $userId, ':f' => $idFormation]);
                }
            }
            $this->pdo->commit();
            return ['ok' => true, 'inscriptionStatus' => $status];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
