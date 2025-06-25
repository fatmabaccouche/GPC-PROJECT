<?php
header('Content-Type: application/json');

$feeds = [
  'https://www.legisocial.fr/rss.xml',
  'https://www.journaldunet.com/management/rss/'
];

$misesajour = [];

foreach ($feeds as $feedUrl) {
  $rss = @simplexml_load_file($feedUrl);
  if ($rss) {
    foreach ($rss->channel->item as $item) {
      $misesajour[] = [
        'title' => (string) $item->title,
        'description' => strip_tags((string) $item->description),
        'link' => (string) $item->link,
        'date' => (string) $item->pubDate
      ];
    }
  }
}

usort($misesajour, function($a, $b) {
  return strtotime($b['date']) - strtotime($a['date']);
});

$misesajour = array_slice($misesajour, 0, 5);

echo json_encode([
  'success' => true,
  'misesajour' => $misesajour
]);
?>
