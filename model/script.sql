CREATE TABLE Formation (
    id_formation INT PRIMARY KEY AUTO_INCREMENT,
    objectif VARCHAR(100) NOT NULL,
    libelle VARCHAR(255) NOT NULL,
    Nb_Max_Interv INT NOT NULL,
    contenu VARCHAR(255),
    date_limite_inscription DATE NOT NULL,
    Cout_Form DOUBLE NOT NULL,
    Id_association INT,
    id_session INT,
    id_domaine INT
) ENGINE=InnoDB;

CREATE TABLE Specification (
    id_type_pub INT NOT NULL,
    id_formation INT NOT NULL,
    PRIMARY KEY (id_type_pub, id_formation)
) ENGINE=InnoDB;

CREATE TABLE Public (
    id_type_pub INT PRIMARY KEY AUTO_INCREMENT,
    nom_type_pub VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE Inscrit (
    id_utilisateur INT NOT NULL,
    id_formation INT NOT NULL,
    date_inscription DATE NOT NULL,
    valide BOOLEAN,
    PRIMARY KEY (id_utilisateur, id_formation)
) ENGINE=InnoDB;

CREATE TABLE Utilisateur (
    id_utilisateur INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    CP INT NOT NULL,
    ville VARCHAR(100),
    email VARCHAR(100) NOT NULL UNIQUE,
    statut ENUM('stagiaire', 'salarie','benevole','admin') NOT NULL,
    Fonction VARCHAR(100),
    Doc_Sup BOOLEAN,
    id_association INT
) ENGINE=InnoDB;

CREATE TABLE Login (
    id_utilisateur INT PRIMARY KEY NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE Association (
    id_association INT PRIMARY KEY AUTO_INCREMENT,
    nom_association VARCHAR(100) NOT NULL,
    description VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE Asso_Interlocuteur (
    Id_interlocuteur INT PRIMARY KEY AUTO_INCREMENT,
    id_association INT NOT NULL,
    courriel VARCHAR(100),
    tel INT,
    fax INT
) ENGINE=InnoDB;

CREATE TABLE Session (
    id_session INT PRIMARY KEY AUTO_INCREMENT,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    lieu VARCHAR(100) NOT NULL,
    nb_places INT NOT NULL,
    horaire VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE Session_intervenant (
    id_session INT NOT NULL,
    id_intervenant INT NOT NULL,
    PRIMARY KEY (id_session, id_intervenant)
) ENGINE=InnoDB;

CREATE TABLE Intervenant (
    id_intervenant INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    tel INT
) ENGINE=InnoDB;

CREATE TABLE Intervenant_Competences (
    id_intervenant INT NOT NULL,
    id_competences INT NOT NULL,
    PRIMARY KEY (id_intervenant, id_competences)
) ENGINE=InnoDB;

CREATE TABLE Competences (
    id_competences INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(100) NOT NULL,
    id_domaine INT
) ENGINE=InnoDB;

CREATE TABLE Domaine (
    id_domaine INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Contraintes de clés étrangères (respectent la logique de liaison originale)
ALTER TABLE Asso_Interlocuteur
    ADD CONSTRAINT fk_asso_interloc_asso FOREIGN KEY (id_association) REFERENCES Association(id_association) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE Login
    ADD CONSTRAINT fk_login_user FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE Utilisateur
    ADD CONSTRAINT fk_utilisateur_asso FOREIGN KEY (id_association) REFERENCES Association(id_association) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE Specification
    ADD CONSTRAINT fk_specification_public FOREIGN KEY (id_type_pub) REFERENCES Public(id_type_pub) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT fk_specification_formation FOREIGN KEY (id_formation) REFERENCES Formation(id_formation) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE Inscrit
    ADD CONSTRAINT fk_inscrit_utilisateur FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT fk_inscrit_formation FOREIGN KEY (id_formation) REFERENCES Formation(id_formation) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE Formation
    ADD CONSTRAINT fk_formation_association FOREIGN KEY (Id_association) REFERENCES Association(id_association) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT fk_formation_session FOREIGN KEY (id_session) REFERENCES Session(id_session) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT fk_formation_domaine FOREIGN KEY (id_domaine) REFERENCES Domaine(id_domaine) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE Session_intervenant
    ADD CONSTRAINT fk_sess_interv_session FOREIGN KEY (id_session) REFERENCES Session(id_session) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT fk_sess_interv_intervenant FOREIGN KEY (id_intervenant) REFERENCES Intervenant(id_intervenant) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE Intervenant_Competences
    ADD CONSTRAINT fk_interv_comp_intervenant FOREIGN KEY (id_intervenant) REFERENCES Intervenant(id_intervenant) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT fk_interv_comp_competence FOREIGN KEY (id_competences) REFERENCES Competences(id_competences) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE Competences
    ADD CONSTRAINT fk_competences_domaine FOREIGN KEY (id_domaine) REFERENCES Domaine(id_domaine) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE utilisateur ADD numUnicom varchar(500);

ALTER TABLE utilisateur ADD adresseComp varchar(500);
