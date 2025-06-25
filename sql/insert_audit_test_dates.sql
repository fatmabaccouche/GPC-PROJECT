-- Données de test pour les audits avec dates d'échéance proches
-- Ces audits apparaîtront automatiquement dans les priorités

INSERT INTO audit (nom_audit, description, date_audit, statut, auditeur) VALUES
('Audit Légal Annuel 2024', 'Audit de conformité légale obligatoire', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'En cours', 'Cabinet Juridique XYZ'),
('Contrôle Sécurité Informatique', 'Vérification des systèmes de sécurité IT', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'Planifié', 'Expert IT Sécurité'),
('Audit Qualité ISO 9001', 'Audit de certification qualité', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'En cours', 'Organisme Certificateur'),
('Contrôle Paie et Charges', 'Vérification des calculs de paie et charges sociales', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Planifié', 'Expert Comptable'),
('Audit Environnemental', 'Contrôle des normes environnementales', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'Planifié', 'Bureau Environnement');

-- Formations avec dates proches
INSERT INTO formation (nom_formation, description, date_formation, statut, formateur) VALUES
('Formation Sécurité Incendie', 'Formation obligatoire sécurité incendie', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'Programmée', 'Pompiers Formation'),
('Sensibilisation RGPD', 'Formation sur la protection des données', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'Programmée', 'Expert RGPD'),
('Gestes et Postures', 'Formation prévention des TMS', DATE_ADD(CURDATE(), INTERVAL 4 DAY), 'Programmée', 'Ergonome Conseil');

-- Événements avec dates proches  
INSERT INTO evenement (nom_evenement, description, date_evenement, statut, organisateur) VALUES
('Réunion Mensuelle RH', 'Point mensuel équipe RH', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Planifié', 'Directeur RH'),
('Entretiens Annuels', 'Session entretiens annuels managers', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'Planifié', 'Service RH'),
('Comité Entreprise', 'Réunion trimestrielle CE', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'Planifié', 'Secrétaire CE');
