<?php
header('Content-Type: application/json');

// Citations inspirantes RH avec sources externes
$citations = [
  [
    'text' => '85% des emplois de 2030 n\'existent pas encore aujourd\'hui',
    'source' => 'World Economic Forum',
    'category' => 'futur-travail'
  ],
  [
    'text' => 'Les entreprises avec des employés engagés sont 23% plus rentables',
    'source' => 'Gallup State of the Workplace',
    'category' => 'engagement'
  ],
  [
    'text' => '78% des RH considèrent l\'IA comme prioritaire pour 2025',
    'source' => 'Deloitte Human Capital Trends',
    'category' => 'innovation'
  ],
  [
    'text' => 'Le coût du turnover représente 150% du salaire annuel d\'un employé',
    'source' => 'Society for Human Resource Management',
    'category' => 'retention'
  ],
  [
    'text' => '92% des employés préfèrent le travail hybride',
    'source' => 'Microsoft Work Trend Index',
    'category' => 'travail-hybride'
  ],
  [
    'text' => 'Les entreprises diversifiées ont 35% plus de chances de surperformer',
    'source' => 'McKinsey Diversity Report',
    'category' => 'diversite'
  ],
  [
    'text' => '70% des compétences actuelles seront obsolètes d\'ici 2030',
    'source' => 'World Economic Forum',
    'category' => 'formation'
  ],
  [
    'text' => 'Le bien-être au travail augmente la productivité de 31%',
    'source' => 'Harvard Business Review',
    'category' => 'bien-etre'
  ]
];

// Mélanger les citations pour la variété
shuffle($citations);

echo json_encode([
  'success' => true,
  'data' => $citations,
  'citations' => $citations  // Compatibilité avec les deux versions JS
]);
?>
