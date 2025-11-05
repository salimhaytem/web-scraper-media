<?php
$file = "../data/media_data.json";
$data = [];

if(file_exists($file)){
    $json = file_get_contents($file);
    $data = json_decode($json, true);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Médias Scrapés</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        img { max-width: 200px; margin: 10px; }
        iframe { width: 400px; height: 250px; margin: 10px; }
        h2 { margin-top: 40px; }
    </style>
</head>
<body>
<h1>Médias scrapés</h1>

<h2>Images</h2>
<?php if(!empty($data['images'])): ?>
    <?php foreach ($data['images'] as $img): ?>
        <img src="<?= htmlspecialchars($img) ?>" alt="Image">
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune image trouvée.</p>
<?php endif; ?>

<h2>Vidéos</h2>
<?php if(!empty($data['videos'])): ?>
    <?php foreach ($data['videos'] as $vid): ?>
        <?php if(strpos($vid, "youtube.com") !== false || strpos($vid, "vimeo.com") !== false): ?>
            <iframe src="<?= htmlspecialchars($vid) ?>" frameborder="0" allowfullscreen></iframe>
        <?php else: ?>
            <video src="<?= htmlspecialchars($vid) ?>" controls></video>
        <?php endif; ?>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune vidéo trouvée.</p>
<?php endif; ?>

</body>
</html>
