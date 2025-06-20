-- Création de la table documents pour le système de gestion documentaire RH
CREATE TABLE IF NOT EXISTS documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    categorie ENUM('recrutement', 'formation', 'paie', 'teletravail', 'procedures', 'autre') NOT NULL,
    type ENUM('pdf', 'word', 'excel', 'autre') NOT NULL,
    description TEXT,
    nom_fichier VARCHAR(255) NOT NULL,
    taille_fichier INT
);

-- Création du dossier d'upload (à faire manuellement sur le serveur)
-- mkdir uploads/documents/

-- Insertion de quelques documents d'exemple
INSERT INTO documents (titre, categorie, type, description, nom_fichier, taille_fichier) VALUES
(
    'Procédure de recrutement',
    'recrutement',
    'pdf',
    'Document détaillant les étapes du processus de recrutement dans l\'entreprise',
    'procedure_recrutement.pdf',
    245760
),
(
    'Modèle de contrat CDI',
    'recrutement',
    'word',
    'Modèle type de contrat à durée indéterminée',
    'modele_contrat_cdi.docx',
    156432
),
(
    'Grille de salaires 2024',
    'paie',
    'excel',
    'Grille des salaires mise à jour pour l\'année 2024',
    'grille_salaires_2024.xlsx',
    89123
),
(
    'Charte télétravail',
    'teletravail',
    'pdf',
    'Charte définissant les règles et conditions du télétravail',
    'charte_teletravail.pdf',
    198765
),
(
    'Plan de formation 2024',
    'formation',
    'pdf',
    'Plan de formation annuel pour tous les employés',
    'plan_formation_2024.pdf',
    334567
);
