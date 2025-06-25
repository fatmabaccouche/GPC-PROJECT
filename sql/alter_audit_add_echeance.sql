-- Vérifier si les colonnes existent déjà
SET @exist_date_audit = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'audits' AND COLUMN_NAME = 'date_audit');

SET @exist_date_echeance = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'audits' AND COLUMN_NAME = 'date_echeance');

-- Ajouter la colonne date_audit si elle n'existe pas
SET @sql_audit = IF(@exist_date_audit = 0,
    'ALTER TABLE audits ADD COLUMN date_audit DATE COMMENT "Date prévue de l\'audit"',
    'SELECT "Colonne date_audit existe déjà" as message');
PREPARE stmt_audit FROM @sql_audit;
EXECUTE stmt_audit;
DEALLOCATE PREPARE stmt_audit;

-- Ajouter la colonne date_echeance si elle n'existe pas
SET @sql_echeance = IF(@exist_date_echeance = 0,
    'ALTER TABLE audits ADD COLUMN date_echeance DATE COMMENT "Date limite pour terminer l\'audit"',
    'SELECT "Colonne date_echeance existe déjà" as message');
PREPARE stmt_echeance FROM @sql_echeance;
EXECUTE stmt_echeance;
DEALLOCATE PREPARE stmt_echeance;

-- Mettre à jour les audits existants avec des dates d'exemple (seulement si les colonnes sont NULL)
UPDATE audits SET
    date_audit = DATE_ADD(CURDATE(), INTERVAL 10 DAY),
    date_echeance = DATE_ADD(CURDATE(), INTERVAL 3 DAY)
WHERE date_audit IS NULL OR date_echeance IS NULL;

-- Exemples de données avec dates d'échéance proches
INSERT INTO audits (titre, description, date_audit, date_echeance, statut, details) VALUES
('Audit Conformité RGPD', 'Audit de mise en conformité RGPD à terminer avant la visite', DATE_ADD(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'En cours', 'Expert RGPD'),
('Contrôle Qualité Produits', 'Audit qualité à finaliser avant certification', DATE_ADD(CURDATE(), INTERVAL 15 DAY), DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'En cours', 'Responsable Qualité'),
('Audit Sécurité Chantier', 'Inspection sécurité à terminer avant reprise travaux', DATE_ADD(CURDATE(), INTERVAL 12 DAY), DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'Planifié', 'Ingénieur Sécurité'),
('Vérification Comptable', 'Audit comptable à finaliser avant clôture', DATE_ADD(CURDATE(), INTERVAL 20 DAY), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'En cours', 'Expert Comptable');

-- Afficher les audits avec leurs échéances
SELECT titre, date_audit, date_echeance,
       DATEDIFF(date_echeance, CURDATE()) as jours_restants,
       statut
FROM audits
WHERE date_echeance >= CURDATE()
ORDER BY date_echeance;
