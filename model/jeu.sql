-- =========================
-- 1. TABLE DOMAINE
-- =========================
INSERT INTO Domaine (id_domaine, libelle) VALUES
(1, 'Gestion'),
(2, 'Informatique'),
(3, 'Développement durable'),
(4, 'Secourisme'),
(5, 'Communication');

-- =========================
-- 2. TABLE PUBLIC
-- =========================
INSERT INTO Public (id_type_pub, nom_type_pub) VALUES
(1, 'Bénévoles'),
(2, 'Salariés');

-- =========================
-- 3. TABLE ASSOCIATION
-- =========================
INSERT INTO Association (id_association, nom_association, description) VALUES
(1, 'CROSL Lorraine', 'Comité Régional Olympique et Sportif de Lorraine'),
(2, 'Ligue de Football de Lorraine', 'Ligue régionale dédiée au football'),
(3, 'Ligue de Handball de Lorraine', 'Ligue régionale dédiée au handball'),
(4, 'AS Nancy Sport', 'Club sportif de Nancy'),
(5, 'Club Omnisports Metz', 'Club multisports de Metz'),
(6, 'US Thionville', 'Union Sportive de Thionville'),
(7, 'Association Jeunesse et Sport de Verdun', 'Club orienté vers les jeunes sportifs de Verdun');

-- =========================
-- 4. TABLE ASSO_INTERLOCUTEUR
-- =========================
INSERT INTO Asso_Interlocuteur (Id_interlocuteur, id_association, courriel, tel, fax) VALUES
(1, 1, 'xaneth@crosl.fr',        0383000001, NULL),
(2, 1, 'giroux@crosl.fr',        0383000002, NULL),
(3, 2, 'contact@foot-lorraine.fr', 0383001001, NULL),
(4, 3, 'contact@hand-lorraine.fr', 0383002001, NULL),
(5, 4, 'contact@asnancysport.fr',  0383003001, NULL),
(6, 5, 'contact@cometz.fr',        0383004001, NULL),
(7, 6, 'contact@usthionville.fr',  0383005001, NULL),
(8, 7, 'contact@ajs-verdun.fr',    0383006001, NULL);

-- =========================
-- 5. TABLE UTILISATEUR
--    (salariés + bénévoles des clubs)
-- =========================
INSERT INTO Utilisateur (id_utilisateur, nom, prenom, CP, ville, email, statut, Fonction, Doc_Sup, id_association) VALUES
(1,  'Xaneth',  'Michel', 54000, 'Nancy',    'michel.xaneth@crosl.fr',       'admin',  'Directeur de la formation',  TRUE,  1),
(2,  'Giroux',  'Sophie', 54000, 'Nancy',    'sophie.giroux@crosl.fr',       'admin',  'Assistante de formation',   TRUE,  1),
(3,  'Martin',  'Claire', 54100, 'Nancy',    'claire.martin@asnancysport.fr','salarie',  'Responsable administratif', FALSE, 4),
(4,  'Dubois',  'Pierre', 54100, 'Nancy',    'pierre.dubois@asnancysport.fr','stagiaire','Bénévole trésorerie',       FALSE, 4),
(5,  'Leroy',   'Julie',  57000, 'Metz',     'julie.leroy@cometz.fr',        'stagiaire','Bénévole communication',    FALSE, 5),
(6,  'Renard',  'Luc',    57000, 'Metz',     'luc.renard@cometz.fr',         'salarie',  'Chargé de projet',          FALSE, 5),
(7,  'Petit',   'Anne',   57100, 'Thionville','anne.petit@usthionville.fr',  'stagiaire','Bénévole logistique',       FALSE, 6),
(8,  'Moreau',  'Thomas', 57100, 'Thionville','thomas.moreau@usthionville.fr','salarie', 'Coordinateur',              FALSE, 6),
(9,  'Garcia',  'Elena',  55100, 'Verdun',   'elena.garcia@ajs-verdun.fr',   'stagiaire','Animatrice',                FALSE, 7),
(10, 'Lambert', 'Nicolas',55100, 'Verdun',   'nicolas.lambert@ajs-verdun.fr','salarie', 'Directeur sportif',         FALSE, 7),
(11, 'Schmidt', 'Laura',  57050, 'Metz',     'laura.schmidt@foot-lorraine.fr','stagiaire','Bénévole compétitions',    FALSE, 2),
(12, 'Weber',   'Hugo',   57050, 'Metz',     'hugo.weber@foot-lorraine.fr',  'salarie', 'Responsable informatique',  FALSE, 2),
(13, 'Klein',   'Mathilde',57120,'Rombas',   'mathilde.klein@hand-lorraine.fr','stagiaire','Bénévole communication',FALSE, 3),
(14, 'Fischer', 'Sylvain',57120,'Rombas',    'sylvain.fischer@hand-lorraine.fr','salarie','Responsable formation', FALSE, 3);

-- =========================
-- 6. TABLE LOGIN
-- =========================
INSERT INTO Login (id_utilisateur, username, password_hash) VALUES
(1,  'xaneth.m',   '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(2,  'giroux.m',   '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(3,  'martin.c',   '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(4,  'dubois.p',   '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(5,  'leroy.j',    '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(6,  'renard.l',   '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(7,  'petit.a',    '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(8,  'morceau.t',   '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(9,  'garcia.f',   '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(10, 'lambert.n',  '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(11, 'schmidt.l',  '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(12, 'weber.h',    '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(13, 'klein.m',    '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS'),
(14, 'fischer.s',  '$2b$12$6id9H74EYh1JARZsZw0oq.er/TQRAlqbmi4sjq4KyAcbKNKwAiyhS');

-- =========================
-- 7. TABLE COMPETENCES
-- =========================
INSERT INTO Competences (id_competences, libelle, id_domaine) VALUES
(1, 'Gestion associative',                1),
(2, 'Comptabilité avancée',              1),
(3, 'Utilisation du logiciel GestClub',  2),
(4, 'Bureautique collaborative',         2),
(5, 'Sensibilisation éco-responsable',   3),
(6, 'Premiers secours PSC1',             4),
(7, 'Communication digitale',            5),
(8, 'Prise de parole en public',         5);

-- =========================
-- 8. TABLE INTERVENANT
-- =========================
INSERT INTO Intervenant (id_intervenant, nom, prenom, tel) VALUES
(1, 'Bernard', 'Alain',    0383900001),
(2, 'Rossi',   'Maria',    0383900002),
(3, 'Keller',  'François', 0383900003),
(4, 'Nguyen',  'Lien',     0383900004),
(5, 'Durand',  'Paul',     0383900005),
(6, 'Lopez',   'Isabelle', 0383900006);

-- =========================
-- 9. TABLE INTERVENANT_COMPETENCES
-- =========================
INSERT INTO Intervenant_Competences (id_intervenant, id_competences) VALUES
(1, 1),
(1, 2),
(2, 3),
(2, 4),
(3, 5),
(4, 5),
(4, 7),
(5, 6),
(6, 7),
(6, 8);

-- =========================
-- 10. TABLE SESSION
--     (1 session principale par formation pour simplifier)
-- =========================
INSERT INTO Session (id_session, date_debut, date_fin, lieu, nb_places, horaire) VALUES
(1,  '2025-10-05', '2025-10-05', 'Nancy - Maison régionale des sports',         20, '09h00 - 17h00'),
(2,  '2025-10-12', '2025-10-12', 'Metz - Maison des associations',              20, '09h00 - 17h00'),
(3,  '2025-10-19', '2025-10-19', 'Metz - Salle informatique',                   18, '09h00 - 17h00'),
(4,  '2025-11-02', '2025-11-02', 'Nancy - Salle multimédia',                    18, '09h00 - 17h00'),
(5,  '2025-11-09', '2025-11-09', 'Thionville - Centre de formation',            20, '09h00 - 17h00'),
(6,  '2025-11-16', '2025-11-16', 'Verdun - Maison des sports',                  20, '09h00 - 17h00'),
(7,  '2025-11-23', '2025-11-23', 'Nancy - Salle de secourisme',                 16, '09h00 - 17h00'),
(8,  '2025-11-30', '2025-11-30', 'Metz - Gymnase',                              16, '09h00 - 17h00'),
(9,  '2025-12-07', '2025-12-07', 'Nancy - Salle communication',                 20, '09h00 - 17h00'),
(10, '2025-12-14', '2025-12-14', 'Metz - Amphithéâtre de la Maison des sports', 20, '09h00 - 17h00');

-- =========================
-- 11. TABLE FORMATION
--     (lié à un domaine + association organisatrice + session)
-- =========================
INSERT INTO Formation (id_formation, objectif, libelle, Nb_Max_Interv, contenu, date_limite_inscription, Cout_Form, Id_association, id_session, id_domaine) VALUES
(1, 'Approfondir la gestion comptable des clubs',
 'Gestion comptable d''une association sportive', 20,
 'Principes de comptabilité associative, suivi budgétaire, obligations légales.',
 '2025-09-25', 120.00, 1, 1, 1),

(2, 'Initier les bénévoles à la gestion d''un club sportif',
 'Initiation à la gestion associative', 20,
 'Rôles des dirigeants, statuts, responsabilités, outils de suivi simples.',
 '2025-09-30', 80.00, 1, 2, 1),

(3, 'Maîtriser le logiciel GestClub pour la gestion des licenciés',
 'Maîtriser le logiciel GestClub', 18,
 'Paramétrage, gestion des adhérents, export des statistiques.',
 '2025-10-05', 150.00, 2, 3, 2),

(4, 'Développer l''usage des outils numériques collaboratifs',
 'Numérique et collaboration en club', 18,
 'Outils de bureautique collaborative, partage de documents, agendas.',
 '2025-10-18', 90.00, 1, 4, 2),

(5, 'Sensibiliser aux enjeux du développement durable dans le sport',
 'Sport et développement durable', 20,
 'Éco-responsabilité, gestion des déchets, mobilité douce pour les événements.',
 '2025-10-25', 70.00, 1, 5, 3),

(6, 'Accompagner les clubs vers des événements plus responsables',
 'Organisation d''événements éco-responsables', 20,
 'Conception d’événements, choix des prestataires, communication responsable.',
 '2025-11-01', 100.00, 3, 6, 3),

(7, 'Former aux gestes de premiers secours',
 'Premiers secours - niveau 1', 16,
 'Programme PSC1 adapté au milieu sportif.',
 '2025-11-08', 60.00, 1, 7, 4),

(8, 'Améliorer la sécurité des manifestations sportives',
 'Sécurité des manifestations sportives', 16,
 'Gestion des risques, plans de secours, coordination avec les autorités.',
 '2025-11-15', 110.00, 2, 8, 4),

(9, 'Développer la présence des clubs sur le web',
 'Communication digitale pour les clubs', 20,
 'Réseaux sociaux, site web, newsletters, image du club.',
 '2025-11-22', 95.00, 1, 9, 5),

(10,'Valoriser la prise de parole des bénévoles',
 'Prise de parole et leadership bénévole', 20,
 'Techniques d’expression orale, gestion du stress, leadership positif.',
 '2025-11-29', 85.00, 1, 10, 5);

-- =========================
-- 12. TABLE SESSION_INTERVENANT
-- =========================
INSERT INTO Session_intervenant (id_session, id_intervenant) VALUES
(1, 1),   -- Gestion comptable
(2, 1),   -- Gestion associative
(3, 2),   -- GestClub
(4, 2),   -- Numérique collaboratif
(5, 3),   -- Développement durable
(6, 3),   -- Événements éco-responsables
(6, 4),   -- Ajout intervenant communication/éco
(7, 5),   -- Premiers secours
(8, 5),   -- Sécurité manifestations (secourisme + sécurité)
(9, 4),   -- Communication digitale
(9, 6),   -- Communication digitale / prise de parole
(10,6);   -- Leadership et prise de parole

-- =========================
-- 13. TABLE SPECIFICATION
--     (types de public éligibles par formation)
-- =========================
INSERT INTO Specification (id_type_pub, id_formation) VALUES
(1, 1), (2, 1),   -- bénévoles + salariés
(1, 2), (2, 2),
(2, 3),           -- uniquement salariés (logiciel GestClub)
(1, 4), (2, 4),
(1, 5), (2, 5),
(1, 6),           -- plutôt ciblé bénévoles
(1, 7), (2, 7),
(2, 8),           -- sécurité manifestations, plutôt salariés
(1, 9), (2, 9),
(1,10);           -- leadership bénévole

-- =========================
-- 14. TABLE INSCRIT
--     Respect des contraintes :
--     - max 3 formations par participant
--     - max 2 formations dans un même domaine
--     - date_inscription >= 2025-09-01
-- =========================
INSERT INTO Inscrit (id_utilisateur, id_formation, date_inscription, valide) VALUES
-- Utilisateur 1 : Michel Xaneth (1 formation, comm numérique)
(1,  9,  '2025-09-05', TRUE),

-- Utilisateur 2 : Sophie Giroux (2 formations)
(2,  4,  '2025-09-06', TRUE),   -- Numérique et collaboration (Informatique)
(2,  5,  '2025-09-06', TRUE),   -- Sport et développement durable

-- Utilisateur 3 : Claire Martin (3 formations : Gestion, Info, Com)
(3,  1,  '2025-09-07', TRUE),   -- Gestion comptable (Gestion)
(3,  3,  '2025-09-08', TRUE),   -- GestClub (Informatique)
(3,  9,  '2025-09-10', TRUE),   -- Communication digitale (Communication)

-- Utilisateur 4 : Pierre Dubois (2 formations)
(4,  2,  '2025-09-08', TRUE),   -- Gestion associative
(4,  5,  '2025-09-09', TRUE),   -- Sport et développement durable

-- Utilisateur 5 : Julie Leroy (3 formations : DD, Secourisme, Com)
(5,  5,  '2025-09-09', TRUE),   -- Développement durable
(5,  7,  '2025-09-12', TRUE),   -- Premiers secours
(5, 10,  '2025-09-15', FALSE),  -- Prise de parole (inscription en attente de règlement)

-- Utilisateur 6 : Luc Renard (2 formations)
(6,  1,  '2025-09-10', TRUE),   -- Gestion comptable
(6,  3,  '2025-09-11', TRUE),   -- GestClub

-- Utilisateur 7 : Anne Petit (3 formations)
(7,  2,  '2025-09-11', TRUE),   -- Gestion associative
(7,  4,  '2025-09-13', TRUE),   -- Numérique et collaboration
(7,  6,  '2025-09-14', FALSE),  -- Événements éco-responsables (non encore payé)

-- Utilisateur 8 : Thomas Moreau (3 formations : 2 Info, 1 Com)
(8,  3,  '2025-09-12', TRUE),   -- GestClub
(8,  4,  '2025-09-13', TRUE),   -- Numérique
(8,  9,  '2025-09-16', TRUE),   -- Communication digitale

-- Utilisateur 9 : Elena Garcia (2 formations)
(9,  6,  '2025-09-14', TRUE),   -- Événements éco-responsables
(9,  7,  '2025-09-15', TRUE),   -- Premiers secours

-- Utilisateur 10 : Nicolas Lambert (3 formations)
(10, 1,  '2025-09-12', TRUE),   -- Gestion comptable
(10, 8,  '2025-09-17', TRUE),   -- Sécurité manifestations
(10, 9,  '2025-09-18', TRUE),   -- Communication digitale

-- Utilisateur 11 : Laura Schmidt (3 formations)
(11, 4,  '2025-09-13', TRUE),   -- Numérique
(11, 5,  '2025-09-16', TRUE),   -- Développement durable
(11, 9,  '2025-09-19', FALSE),  -- Communication digitale (en attente)

-- Utilisateur 12 : Hugo Weber (2 formations)
(12, 3,  '2025-09-14', TRUE),   -- GestClub
(12, 7,  '2025-09-17', TRUE),   -- Premiers secours

-- Utilisateur 13 : Mathilde Klein (2 formations)
(13, 2,  '2025-09-15', TRUE),   -- Gestion associative
(13, 6,  '2025-09-18', TRUE),   -- Événements éco-responsables

-- Utilisateur 14 : Sylvain Fischer (3 formations : Gestion, Info, Secourisme)
(14, 1,  '2025-09-16', TRUE),   -- Gestion comptable
(14, 3,  '2025-09-18', TRUE),   -- GestClub
(14, 8,  '2025-09-20', TRUE);   -- Sécurité manifestations
