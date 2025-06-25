-- Données de test pour la table priorites_rh

INSERT INTO priorites_rh (source_module, id_source, titre, description, statut) VALUES
('audit', 1, 'Préparer audit légal du 25 juin', 'Rassembler tous les documents nécessaires pour l\'audit légal annuel', 'en attente'),
('formation', 2, 'Envoyer planning de la formation sécurité', 'Diffuser le planning de formation sécurité à tous les employés', 'en attente'),
('evenement', 3, 'Préparer la salle pour l\'événement RH', 'Organiser la salle de conférence pour la réunion mensuelle RH', 'en attente'),
('stagiaires', 4, 'Lire les rapports de stage', 'Examiner et évaluer les rapports de fin de stage des étudiants', 'en attente'),
('documents', 5, 'Vérifier la validité des attestations', 'Contrôler les dates d\'expiration des attestations de formation', 'en attente'),
('recrutement', 6, 'Finaliser les entretiens candidats', 'Programmer et conduire les derniers entretiens pour le poste de développeur', 'en attente'),
('formation', 7, 'Mettre à jour le catalogue formations', 'Ajouter les nouvelles formations 2024 au catalogue', 'terminee'),
('audit', 8, 'Archiver les documents audit 2023', 'Classer et archiver tous les documents de l\'audit de l\'année précédente', 'terminee');
