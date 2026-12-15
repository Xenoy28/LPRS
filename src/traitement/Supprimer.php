<?php

require_once __DIR__ . '/../garde.php';
require_once __DIR__ . '/../repository/UtilisateurRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['user_id'])) {
    header('Location: ../../index.php?page=login');
    exit;
}

csrf_exiger();

$repo = new UtilisateurRepository();
$moi = $repo->getById($_SESSION['user_id']);
if (!$moi || !password_verify($_POST['mot_de_passe'] ?? '', $moi->getMdpUtilisateur())) {
    header('Location: ../../index.php?page=profil&erreur=' . urlencode('Mot de passe incorrect : le compte n\'a pas été supprimé.'));
    exit;
}

if ($_SESSION['user_role'] === 'gestionnaire' && $repo->nombreGestionnaires() <= 1) {
    header('Location: ../../index.php?page=profil&erreur=' . urlencode('Impossible de supprimer le dernier gestionnaire.'));
    exit;
}

$repo->supprimer($_SESSION['user_id']);
session_destroy();
header('Location: ../../index.php');
exit;
