<?php
header('Content-Type: application/json');

$feeds = [
  'https://www.forbes.com/leadership/feed/',
  'https://www.humanresourcestoday.com/rss/'
];

$tendances = [];

foreach ($feeds as $feedUrl) {
  $rss = @simplexml_load_file($feedUrl);
  if ($rss) {
    foreach ($rss->channel->item as $item) {
      $tendances[] = [
        'title' => (string) $item->title,
        'description' => strip_tags((string) $item->description),
        'link' => (string) $item->link,
        'date' => (string) $item->pubDate
      ];
    }
  }
}

usort($tendances, function($a, $b) {
  return strtotime($b['date']) - strtotime($a['date']);
});

$tendances = array_slice($tendances, 0, 5);

echo json_encode([
  'success' => true,
  'tendances' => $tendances
]);
?>
