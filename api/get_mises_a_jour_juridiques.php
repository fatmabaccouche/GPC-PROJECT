<?php
header('Content-Type: application/json');

// Mises à jour juridiques RH récentes
$misesAJour = [
  [
    'titre' => 'Réforme des retraites : impact RH',
    'date_maj' => date('F Y'),
    'description' => 'Nouvelles modalités de départ à la retraite et impact sur la gestion des carrières en entreprise.',
    'urgence' => false,
    'source' => 'Légifrance'
  ],
  [
    'titre' => 'Droit à la déconnexion renforcé',
    'date_maj' => date('F Y'),
    'description' => 'Nouvelles obligations pour les entreprises concernant le respect des temps de repos et la déconnexion numérique.',
    'urgence' => false,
    'source' => 'Code du travail'
  ],
  [
    'titre' => 'Évolution du SMIC et des minima conventionnels',
    'date_maj' => date('F Y'),
    'description' => 'Revalorisation du SMIC et impact sur les grilles salariales des conventions collectives.',
    'urgence' => false,
    'source' => 'Ministère du Travail'
  ],
  [
    'titre' => 'Nouvelles règles sur le harcèlement au travail',
    'date_maj' => date('F Y'),
    'description' => 'Renforcement des obligations de prévention et de traitement du harcèlement moral et sexuel.',
    'urgence' => false,
    'source' => 'Code pénal'
  ],
  [
    'titre' => 'Index égalité professionnelle : nouvelles modalités',
    'date_maj' => date('F Y'),
    'description' => 'Évolution du calcul et des obligations de publication de l\'index égalité femmes-hommes.',
    'urgence' => false,
    'source' => 'Ministère du Travail'
  ],
  [
    'titre' => 'Télétravail : cadre juridique actualisé',
    'date_maj' => date('F Y'),
    'description' => 'Nouvelles dispositions concernant l\'organisation du télétravail et les droits des salariés.',
    'urgence' => false,
    'source' => 'Code du travail'
  ]
];

// Trier par urgence puis par date
usort($misesAJour, function($a, $b) {
  if ($a['urgence'] != $b['urgence']) {
    return $b['urgence'] - $a['urgence'];
  }
  return 0;
});

echo json_encode([
  'success' => true,
  'data' => $misesAJour,
  'mises_a_jour' => $misesAJour  // Compatibilité avec les deux versions JS
]);
?>
