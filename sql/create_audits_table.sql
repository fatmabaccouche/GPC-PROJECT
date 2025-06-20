-- Création de la table audits pour le système RH
CREATE TABLE IF NOT EXISTS audits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    statut ENUM('conforme', 'non-conforme', 'mixte') DEFAULT 'conforme',
    details JSON,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertion de quelques données d'exemple
INSERT INTO audits (titre, description, statut, details) VALUES 
(
    'Audit Conformité RGPD',
    'Vérification de la conformité aux règlements de protection des données',
    'conforme',
    '[{"texte":"Politique de confidentialité mise à jour","type":"success"},{"texte":"Formation RGPD effectuée","type":"success"},{"texte":"Registre des traitements complet","type":"success"}]'
),
(
    'Audit Sécurité au Travail',
    'Contrôle des mesures de sécurité et de prévention des risques',
    'non-conforme',
    '[{"texte":"Équipements de protection individuelle disponibles","type":"success"},{"texte":"Formation sécurité manquante pour 3 employés","type":"error"},{"texte":"Plan d\'évacuation à mettre à jour","type":"warning"}]'
),
(
    'Audit Formation Continue',
    'Évaluation du programme de formation et développement des compétences',
    'mixte',
    '[{"texte":"Budget formation respecté","type":"success"},{"texte":"Taux de participation satisfaisant","type":"success"},{"texte":"Évaluation des formations à améliorer","type":"warning"}]'
);
