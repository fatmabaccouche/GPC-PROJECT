<?php
header('Content-Type: application/json');

$feeds = [
  'https://feeds.feedburner.com/HumanResourcesToday',
  'https://www.hrbartender.com/feed/'
];

$pratiques = [];

foreach ($feeds as $feedUrl) {
  $rss = @simplexml_load_file($feedUrl);
  if ($rss) {
    foreach ($rss->channel->item as $item) {
      $pratiques[] = [
        'title' => (string) $item->title,
        'description' => strip_tags((string) $item->description),
        'link' => (string) $item->link,
        'date' => (string) $item->pubDate
      ];
    }
  }
}

usort($pratiques, function($a, $b) {
  return strtotime($b['date']) - strtotime($a['date']);
});

$pratiques = array_slice($pratiques, 0, 5);

echo json_encode([
  'success' => true,
  'data' => $pratiques,
  'pratiques' => $pratiques  // Compatibilité avec les deux versions JS
]);
?>
