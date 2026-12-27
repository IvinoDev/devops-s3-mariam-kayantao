<?php
header("Content-Type: text/html; charset=utf-8");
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
<h1>Informations (non sensibles)</h1>
<ul>
<li>Application : TP DevOps — PHP/Apache conteneurisé</li>
<li>Version déployée : <?= htmlspecialchars($version) ?></li>
<li>Environnement d'exécution : conteneur Linux (Apache + PHP <?= phpversion() ?>)</li>
<li>Endpoints : <code>/</code>, <code>/info.php</code>, <code>/health.php</code> (JSON)</li>
</ul>
<p><a href="/">Retour à l'accueil</a></p>
</body>
</html>