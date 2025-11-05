<?php
$file = "../data/media_data.json";

// URL à scraper
$url = "https://example.com"; // Remplace par le site que tu veux scraper

// cURL pour récupérer la page
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64)");
$html = curl_exec($ch);
curl_close($ch);

// DOMDocument et XPath
$dom = new DOMDocument();
@$dom->loadHTML($html);
$xpath = new DOMXPath($dom);

$media_data = [
    'images' => [],
    'videos' => []
];

// Récupérer toutes les images <img>
$images = $xpath->query('//img');
foreach ($images as $img) {
    $src = $img->getAttribute('src');
    if ($src) {
        $media_data['images'][] = $src;
    }
}

// Récupérer toutes les vidéos <video>
$videos = $xpath->query('//video');
foreach ($videos as $video) {
    $src = $video->getAttribute('src');
    if ($src) {
        $media_data['videos'][] = $src;
    }
}

// Récupérer toutes les vidéos intégrées <iframe> (YouTube, Vimeo…)
$iframes = $xpath->query('//iframe');
foreach ($iframes as $iframe) {
    $src = $iframe->getAttribute('src');
    if ($src && (strpos($src, "youtube.com") !== false || strpos($src, "vimeo.com") !== false)) {
        $media_data['videos'][] = $src;
    }
}

// Sauvegarder dans JSON
file_put_contents($file, json_encode($media_data, JSON_PRETTY_PRINT));

echo "Scraping terminé ! Données enregistrées dans 'media_data.json'.";
?>
