<?php
    $version = getenv("APP_VERSION") ?: "1.0.0";
?>
<!doctype html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Informations — TP Docker PHP</title>
        <style>body{font-family:Arial;margin:3rem;line-height:1.5}</style>
    </head>
    <body>
        <h1>Informations non sensibles de l'application</h1>
        <ul>
            <li>Nom : tp-docker-php</li>
            <li>Version : <?= htmlspecialchars($version) ?></li>
            <li>Serveur web : Apache avec PHP <?= phpversion() ?></li>
        </ul>
        <p><a href="/">Retour à l'accueil</a></p>
    </body>
</html>