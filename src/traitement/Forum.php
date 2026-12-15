<?php
require_once __DIR__ . '/../garde.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: Login.php');
    exit;
}

require_once __DIR__ . '/../repository/CanalRepository.php';
require_once __DIR__ . '/../repository/PostRepository.php';
require_once __DIR__ . '/../repository/ReponseRepository.php';

const FORUM_URL = 'index.php?page=forum';

const LONGUEUR_TITRE   = 150;
const LONGUEUR_MESSAGE = 5000;
const POSTS_PAR_PAGE   = 10;

function e($texte)
{
    return htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
}

function lien_forum(array $params = [])
{
    if (!$params) {
        return FORUM_URL;
    }
    return FORUM_URL . (strpos(FORUM_URL, '?') === false ? '?' : '&') . http_build_query($params);
}

function format_date($date)
{
    return date('d/m/Y à H:i', strtotime($date));
}
