<?php
header('Content-Type: application/json');

// Tendances RH du moment avec données dynamiques
$tendances = [
  [
    'titre' => 'Intelligence Artificielle en RH',
    'description' => 'L\'IA révolutionne le recrutement, l\'évaluation des performances et la gestion des talents.',
    'statut' => 'hot',
    'badge' => '🔥 Tendance',
    'evolution' => '+' . rand(45, 55) . '% d\'adoption',
    'impact' => 'ROI: +' . rand(25, 35) . '%'
  ],
  [
    'titre' => 'Travail Hybride',
    'description' => 'Modèle de travail flexible combinant présentiel et télétravail pour optimiser la productivité.',
    'statut' => 'rising',
    'badge' => '📈 En hausse',
    'evolution' => '+' . rand(35, 45) . '% d\'entreprises',
    'impact' => 'Satisfaction: +' . rand(40, 50) . '%'
  ],
  [
    'titre' => 'People Analytics',
    'description' => 'Utilisation des données pour optimiser les décisions RH et prédire les tendances.',
    'statut' => 'rising',
    'badge' => '📈 En hausse',
    'evolution' => '+' . rand(40, 50) . '% d\'adoption',
    'impact' => 'Précision: +' . rand(55, 65) . '%'
  ],
  [
    'titre' => 'Diversité et Inclusion',
    'description' => 'Programmes structurés pour créer des environnements de travail plus inclusifs.',
    'statut' => 'hot',
    'badge' => '🔥 Tendance',
    'evolution' => '+' . rand(50, 60) . '% d\'initiatives',
    'impact' => 'Impact: +' . rand(25, 35) . '%'
  ],
  [
    'titre' => 'Automatisation RH',
    'description' => 'Digitalisation des processus RH pour gagner en efficacité et réduire les tâches répétitives.',
    'statut' => 'rising',
    'badge' => '📈 En hausse',
    'evolution' => '+' . rand(55, 65) . '% d\'adoption',
    'impact' => 'Gain temps: ' . rand(30, 40) . '%'
  ],
  [
    'titre' => 'Bien-être au Travail',
    'description' => 'Focus sur la santé mentale et physique des employés pour améliorer l\'engagement.',
    'statut' => 'stable',
    'badge' => '💚 Stable',
    'evolution' => '+' . rand(20, 30) . '% d\'investissement',
    'impact' => 'Rétention: +' . rand(15, 25) . '%'
  ]
];

// Mélanger pour la variété
shuffle($tendances);

echo json_encode([
  'success' => true,
  'data' => $tendances,
  'tendances' => $tendances  // Compatibilité avec les deux versions JS
]);
?>
