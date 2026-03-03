<?php
const API_URL = "https://whenisthenextmcufilm.com/api";

$ch = curl_init(API_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Marvel App PHP)');

$result = curl_exec($ch);
$data = json_decode($result, true);

curl_close($ch);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proxima Pelicula Marvel</title>
    <!-- Aquí llamamos a tu archivo CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <?php if ($data): ?>
            <div class="card">
                <img src="<?= htmlspecialchars($data['poster_url']) ?>" alt="Poster de <?= htmlspecialchars($data['title']) ?>">
                <h2><?= htmlspecialchars($data['title']) ?></h2>

                <?php if ($data['days_until'] > 0): ?>
                    <p>Faltan <strong><?= $data['days_until'] ?></strong> días.</p>
                <?php else: ?>
                    <p>¡Ya disponible en cines!</p>
                <?php endif; ?>

                <p><strong>Estreno:</strong> <?= $data['release_date'] ?></p>

                <p>La sigueinte es:<?= $data["following_production"]["title"] ?></p>
                <p>Hola</p>
            </div>
        <?php else: ?>
            <p style="color: white; text-align: center;">No se pudo cargar la información.</p>
        <?php endif; ?>
    </main>
</body>

</html>