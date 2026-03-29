SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE promotions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    pilote_id INT,
    -- Will add foreign key later to avoid circular dependency initially
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    promo_id INT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (promo_id) REFERENCES promotions(id) ON DELETE SET NULL
);

ALTER TABLE promotions ADD CONSTRAINT fk_pilote FOREIGN KEY (pilote_id) REFERENCES users(id) ON DELETE SET NULL;

CREATE TABLE entreprises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    description TEXT,
    email VARCHAR(255),
    telephone VARCHAR(20),
    ville VARCHAR(100)
);

CREATE TABLE evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entreprise_id INT NOT NULL,
    user_id INT NOT NULL,
    note INT CHECK (note >= 1 AND note <= 5),
    commentaire TEXT,
    FOREIGN KEY (entreprise_id) REFERENCES entreprises(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE offres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entreprise_id INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    remuneration DECIMAL(10,2),
    date_debut DATE,
    duree INT COMMENT 'en semaines',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entreprise_id) REFERENCES entreprises(id) ON DELETE CASCADE
);

CREATE TABLE competences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE offres_competences (
    offre_id INT NOT NULL,
    competence_id INT NOT NULL,
    PRIMARY KEY (offre_id, competence_id),
    FOREIGN KEY (offre_id) REFERENCES offres(id) ON DELETE CASCADE,
    FOREIGN KEY (competence_id) REFERENCES competences(id) ON DELETE CASCADE
);

CREATE TABLE candidatures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    offre_id INT NOT NULL,
    etudiant_id INT NOT NULL,
    cv_path VARCHAR(255),
    lm_path VARCHAR(255),
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (offre_id) REFERENCES offres(id) ON DELETE CASCADE,
    FOREIGN KEY (etudiant_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE wishlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    offre_id INT NOT NULL,
    etudiant_id INT NOT NULL,
    FOREIGN KEY (offre_id) REFERENCES offres(id) ON DELETE CASCADE,
    FOREIGN KEY (etudiant_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE(offre_id, etudiant_id)
);

-- Insert dummy data
INSERT INTO roles (id, nom) VALUES (1, 'Admin'), (2, 'Pilote'), (3, 'Etudiant');
-- Note: passwords are 'password' but hashed with bcrypt for test data. ($2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi)
INSERT INTO users (id, nom, prenom, email, password, role_id) VALUES 
(1, 'Admin', 'Super', 'admin@cesi.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
(2, 'Pilote1', 'Paul', 'pilote1@cesi.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
(3, 'Pilote2', 'Marie', 'pilote2@cesi.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2);

INSERT INTO promotions (id, nom, pilote_id) VALUES
(1, 'A2', 2),
(2, 'A3', 3);

INSERT INTO users (nom, prenom, email, password, role_id, promo_id) VALUES
('Dupont', 'Jean', 'jean.dupont@viacesi.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1),
('Martin', 'Sophie', 'sophie.martin@viacesi.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1),
('Durand', 'Pierre', 'pierre.durand@viacesi.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 2),
('Leroy', 'Alice', 'alice.leroy@viacesi.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 2),
('Moreau', 'Luc', 'luc.moreau@viacesi.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1);

INSERT INTO entreprises (id, nom, description, email, telephone, ville) VALUES
(1, 'TechCorp', 'Entreprise de services du numérique.', 'contact@techcorp.com', '0102030405', 'Paris'),
(2, 'WebAgency', 'Création de sites web.', 'hello@webagency.fr', '0203040506', 'Lyon'),
(3, 'DataSoft', 'Spécialistes en Big Data.', 'info@datasoft.io', '0304050607', 'Toulouse'),
(4, 'DevInnov', 'Développement de logiciels sur mesure.', 'contact@devinnov.net', '0405060708', 'Bordeaux'),
(5, 'SecurIT', 'Cybersécurité et audits industriels.', 'admin@securit.com', '0506070809', 'Nantes');

INSERT INTO offres (id, entreprise_id, titre, description, remuneration, date_debut, duree) VALUES
(1, 1, 'Développeur Fullstack PHP', 'Développement d\'applications en PHP 8 sans framework.', 1200.00, '2025-05-01', 24),
(2, 2, 'Stagiaire Frontend React', 'Création d\'interfaces dynamiques.', 900.00, '2025-06-01', 12),
(3, 3, 'Data Analyst', 'Analyse de données et machine learning.', 1500.00, '2025-04-15', 24),
(4, 4, 'Développeur Mobile', 'Développement Flutter iOS/Android.', 1100.00, '2025-05-15', 16),
(5, 5, 'Consultant Cybersécurité', 'Audit d\'infrastructure.', 1300.00, '2025-07-01', 20),
(6, 1, 'DevOps Junior', 'Automatisation des déploiements.', 1000.00, '2025-06-15', 12),
(7, 2, 'UI/UX Designer', 'Maquettage et prototypage web.', 850.00, '2025-05-01', 10),
(8, 3, 'Ingénieur Data', 'Architecture de pipelines data ETL.', 1600.00, '2025-09-01', 24),
(9, 4, 'Développeur C++', 'Optimisation de moteurs de calcul.', 1400.00, '2025-04-01', 24),
(10, 5, 'Pentester', 'Tests d\'intrusion physiques et logiques.', 1250.00, '2025-06-01', 16);

INSERT INTO competences (id, nom) VALUES
(1, 'PHP'), (2, 'MySQL'), (3, 'React'), (4, 'Python'), (5, 'Docker'), (6, 'Flutter'), (7, 'C++'), (8, 'Sécurité');

INSERT INTO offres_competences (offre_id, competence_id) VALUES
(1, 1), (1, 2), (2, 3), (3, 4), (4, 6), (5, 8), (6, 5), (8, 4), (9, 7), (10, 8);

SET FOREIGN_KEY_CHECKS = 1;
