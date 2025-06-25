<?php
header('Content-Type: application/json');

// Mots-clés spécifiques pour responsables RH
$hr_manager_keywords = [
  'responsable rh', 'hr manager', 'directeur rh', 'hr director', 'drh',
  'stratégie rh', 'hr strategy', 'politique rh', 'hr policy', 'transformation rh',
  'gestion des talents', 'talent management', 'planification rh', 'hr planning',
  'budget rh', 'hr budget', 'indicateurs rh', 'hr metrics', 'kpi rh',
  'leadership rh', 'hr leadership', 'équipe rh', 'hr team', 'organisation rh',
  'processus rh', 'hr process', 'digitalisation rh', 'hr digitalization',
  'innovation rh', 'hr innovation', 'changement organisationnel', 'organizational change',
  'culture d\'entreprise', 'company culture', 'engagement employé', 'employee engagement',
  'rétention des talents', 'talent retention', 'marque employeur', 'employer branding'
];

$feeds = [
  [
    'url' => 'https://rss.hrdive.com/',
    'name' => 'HR Dive',
    'limit' => 2
  ],
  [
    'url' => 'https://www.hrbartender.com/feed/',
    'name' => 'HR Bartender',
    'limit' => 2
  ],
  [
    'url' => 'https://feeds.feedburner.com/HumanResourcesToday',
    'name' => 'Human Resources Today',
    'limit' => 1
  ]
];

// Fonction pour vérifier si un article est pertinent pour les responsables RH
function isHRManagerRelevant($title, $description, $keywords) {
  $text = strtolower($title . ' ' . $description);
  foreach ($keywords as $keyword) {
    if (strpos($text, strtolower($keyword)) !== false) {
      return true;
    }
  }
  return false;
}

$articles = [];

foreach ($feeds as $feed) {
  $rss = @simplexml_load_file($feed['url']);
  if ($rss && isset($rss->channel->item)) {
    $count = 0;
    foreach ($rss->channel->item as $item) {
      if ($count >= $feed['limit']) break;

      $title = (string) $item->title;
      $description = strip_tags((string) $item->description);

      // Filtrer seulement les articles pertinents pour les responsables RH
      if (isHRManagerRelevant($title, $description, $hr_manager_keywords)) {
        $articles[] = [
          'title' => $title,
          'link' => (string) $item->link,
          'date' => (string) $item->pubDate,
          'description' => $description,
          'source' => $feed['name']
        ];
        $count++;
      }
    }
  }
}

// Si pas assez d'articles des flux RSS, ajouter des articles de fallback variés
if (count($articles) < 6) {
  $fallbackArticles = [
    [
      'title' => 'Stratégie RH 2024 : priorités des directeurs RH',
      'link' => 'https://www.hrbartender.com/',
      'date' => date('r'),
      'description' => 'Les responsables RH redéfinissent leurs priorités : transformation digitale, gestion des talents et culture d\'entreprise.',
      'source' => 'HR Leadership'
    ],
    [
      'title' => 'Budget RH : optimisation et ROI pour les DRH',
      'link' => 'https://www.hrdive.com/',
      'date' => date('r', strtotime('-1 day')),
      'description' => 'Comment les directeurs RH maximisent l\'impact de leur budget avec des indicateurs de performance clés.',
      'source' => 'HR Finance'
    ],
    [
      'title' => 'Leadership RH : compétences essentielles du responsable moderne',
      'link' => 'https://www.shrm.org/',
      'date' => date('r', strtotime('-2 days')),
      'description' => 'Les compétences indispensables pour les responsables RH : vision stratégique, agilité et intelligence émotionnelle.',
      'source' => 'HR Management'
    ]
  ];

  // Ajouter les articles de fallback pour compléter (maximum 3 articles)
  $needed = 3 - count($articles);
  if ($needed > 0) {
    $articles = array_merge($articles, array_slice($fallbackArticles, 0, $needed));
  }

  // Limiter à 3 articles maximum
  $articles = array_slice($articles, 0, 3);
}

usort($articles, function($a, $b) {
  return strtotime($b['date']) - strtotime($a['date']);
});

$articles = array_slice($articles, 0, 10);

echo json_encode([
  'success' => true,
  'data' => $articles,
  'articles' => $articles  // Compatibilité avec les deux versions JS
]);
?>
