<?php
// Session sécurisée + contrôle d'accès + CSRF, chargé par toutes les pages.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

// Déconnexion automatique après 30 minutes d'inactivité
if (!empty($_SESSION['user_id'])) {
    if (time() - ($_SESSION['derniere_activite'] ?? time()) > 1800) {
        $_SESSION = [];
    } else {
        $_SESSION['derniere_activite'] = time();
    }
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

const MEMBRES = ['etudiant', 'alumni', 'partenaire', 'professeur'];
function h($texte)
{
    return htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
}
function exiger(array $roles = [], $racine = '../../')
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . $racine . 'index.php?page=login&erreur=' . urlencode('Veuillez vous connecter.'));
        exit;
    }
    if ($roles && !in_array($_SESSION['user_role'], $roles, true)) {
        header('Location: ' . $racine . 'index.php?erreur=' . urlencode('Accès refusé pour votre profil.'));
        exit;
    }
}

// Adresse de base du site, utilisée dans les liens envoyés par email.
// On ne se fie PAS à l'en-tête Host (falsifiable) : adresse lue dans src/config_site.php,
// ou, à défaut, uniquement en local (localhost / 127.0.0.1). Retourne '' si non configuré.
function urlSite()
{
    $fichier = __DIR__ . '/config_site.php';
    if (is_file($fichier)) {
        $config = require $fichier;
        return rtrim((string)($config['url'] ?? ''), '/');
    }
    $hote = $_SERVER['HTTP_HOST'] ?? '';
    if (preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $hote)) {
        $schema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $schema . '://' . $hote . rtrim(dirname($_SERVER['SCRIPT_NAME'], 3), '/');
    }
    return '';
}

// ---------- Protection CSRF (un seul système pour le site) ----------
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_champ()
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}
function csrf_valide()
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}
function csrf_exiger()
{
    if (!csrf_valide()) {
        http_response_code(403);
        exit('Requête invalide (jeton de sécurité). Revenez en arrière, rechargez la page et réessayez.');
    }
}
