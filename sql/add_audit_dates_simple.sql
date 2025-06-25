-- Script simple pour ajouter les colonnes de date à la table audits

-- Ajouter les colonnes (ignorer l'erreur si elles existent déjà)
ALTER TABLE audits ADD COLUMN date_audit DATE COMMENT 'Date prévue de l\'audit';
ALTER TABLE audits ADD COLUMN date_echeance DATE COMMENT 'Date limite pour terminer l\'audit';

-- Mettre à jour les audits existants avec des dates d'exemple
UPDATE audits SET 
    date_audit = DATE_ADD(CURDATE(), INTERVAL 10 DAY),
    date_echeance = DATE_ADD(CURDATE(), INTERVAL 3 DAY) 
WHERE (date_audit IS NULL OR date_echeance IS NULL) AND id IS NOT NULL;

-- Vérifier la structure finale
DESCRIBE audits;
