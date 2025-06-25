<?php
header('Content-Type: application/json');

// Mises à jour juridiques spécifiques aux responsables RH
$misesAJour = [
  [
    'titre' => 'Obligations RH : nouveau cadre légal du télétravail',
    'date_maj' => date('F Y'),
    'description' => 'Nouvelles obligations pour les responsables RH concernant la mise en place et le suivi du télétravail : accords d\'entreprise, évaluation des risques et droit à la déconnexion.',
    'urgence' => true,
    'source' => 'Code du travail',
    'url_info' => 'https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000006072050/LEGISCTA000035640828/'
  ],
  [
    'titre' => 'Index égalité professionnelle : responsabilités RH renforcées',
    'date_maj' => date('F Y'),
    'description' => 'Nouvelles obligations pour les DRH : calcul, publication et plan d\'action en cas d\'index insuffisant. Sanctions financières en cas de non-respect.',
    'urgence' => false,
    'source' => 'Code du travail',
    'url_info' => 'https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000037388328'
  ],
  [
    'titre' => 'Formation professionnelle : nouvelles responsabilités employeur',
    'date_maj' => date('F Y'),
    'description' => 'Évolution des obligations RH en matière de formation : entretien professionnel, bilan à 6 ans et sanctions en cas de manquement.',
    'urgence' => false,
    'source' => 'Code du travail',
    'url_info' => 'https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000006072050/LEGISCTA000006177843/'
  ],
  [
    'titre' => 'Prévention harcèlement : obligations renforcées pour les RH',
    'date_maj' => date('F Y'),
    'description' => 'Nouvelles exigences pour les responsables RH : procédures de signalement, formation des managers et responsabilité de l\'employeur.',
    'urgence' => true,
    'source' => 'Code pénal',
    'url_info' => 'https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000006417978'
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
