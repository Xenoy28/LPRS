<?php
// Mémorise le thème choisi (cookie) puis revient à la page précédente
$theme = ($_GET['t'] ?? '') === 'light' ? 'light' : 'dark';
setcookie('lprs-theme', $theme, ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);

$retour = $_SERVER['HTTP_REFERER'] ?? '';
$memeSite = parse_url($retour, PHP_URL_HOST) === parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
header('Location: ' . ($retour !== '' && $memeSite ? $retour : '../../index.php'));
exit;