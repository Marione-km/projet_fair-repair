
CREATE TABLE IF NOT EXISTS UTILISATEUR (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    role ENUM('client', 'reparateur', 'admin','moderateur') NOT NULL DEFAULT 'client',
    telephone VARCHAR(20) NULL,
    adresse TEXT NULL,
    siret VARCHAR(14) NULL,
    nom_atelier VARCHAR(150) NULL,
    adresse_atelier TEXT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS SERVICE (
    id_service INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT NULL,
    prix DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    duree_minutes INT NOT NULL DEFAULT 0,
    id_utilisateur INT NOT NULL,
    FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS RENDEZ_VOUS (
    id_rendez_vous INT AUTO_INCREMENT PRIMARY KEY,
    date_heure DATETIME NOT NULL,
    type_velo VARCHAR(100) NOT NULL,
    description_probleme TEXT NULL,
    statut ENUM('en_attente', 'confirme', 'en_cours', 'termine', 'annule') NOT NULL DEFAULT 'en_attente',
    prix_total DECIMAL(10, 2) NOT NULL,
    est_paye BOOLEAN NOT NULL DEFAULT FALSE,
    mode_paiement VARCHAR(50) NULL,
    date_paiement DATETIME NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    motif_annulation TEXT NULL;
    id_client INT NOT NULL,
    id_reparateur INT NOT NULL,
    id_service INT NOT NULL,
    FOREIGN KEY (id_client) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_reparateur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_service) REFERENCES SERVICE(id_service) ON DELETE CASCADE
) ENGINE=InnoDB
CREATE TABLE IF NOT EXISTS AVIS (
    id_avis INT AUTO_INCREMENT PRIMARY KEY,
    note INT NOT NULL CHECK (note BETWEEN 1 AND 5),
    commentaire TEXT NULL,
    date_avis DATETIME DEFAULT CURRENT_TIMESTAMP,
    est_visible BOOLEAN NOT NULL DEFAULT TRUE,
    id_client INT NOT NULL,
    id_rendez_vous INT NOT NULL UNIQUE, 
    id_moderateur INT NULL,
    FOREIGN KEY (id_client) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_rendez_vous) REFERENCES RENDEZ_VOUS(id_rendez_vous) ON DELETE CASCADE,
    FOREIGN KEY (id_moderateur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS SIGNALEMENT (
    id_signalement INT AUTO_INCREMENT PRIMARY KEY,
    motif TEXT NOT NULL,
    statut ENUM('en_attente', 'en_cours', 'traite', 'rejete') NOT NULL DEFAULT 'en_attente',
    date_signalement DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_traitement DATETIME NULL,
    id_auteur INT NOT NULL,
    id_cible INT NULL,
    id_moderateur INT NULL,
    FOREIGN KEY (id_auteur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_cible) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE SET NULL,
    FOREIGN KEY (id_moderateur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE SET NULL
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS QUESTION_SECURITE (
    id_question INT AUTO_INCREMENT PRIMARY KEY,
    libelle_question VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO QUESTION_SECURITE (libelle_question) VALUES
('Quel est le nom de votre premier animal de compagnie ?'),
('Quelle est votre ville de naissance ?'),
('Quel est le nom de votre école primaire ?'),
('Quelle est la marque de votre premier vélo ?');

cREATE TABLE IF NOT EXISTS REPONSE_SECURITE (
    id_reponse INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    id_question INT NOT NULL,
    reponse_hash VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_question) REFERENCES QUESTION_SECURITE(id_question) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE UTILISATEUR 
ADD COLUMN conditions_acceptees TINYINT(1) NOT NULL DEFAULT 0,
ADD COLUMN date_acceptation_conditions DATETIME NULL;