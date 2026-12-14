<?php

require_once __DIR__ . '/../repository/OffreRepository.php';
require_once __DIR__ . '/../repository/CandidatureRepository.php';
$offre = (new OffreRepository())->getById((int)($_GET['id'] ?? 0));
if (!$offre || (int)$offre->getIdAuteur() !== (int)$_SESSION['user_id']) {
    header('Location: index.php?page=offres&erreur=' . urlencode('Seul l\'auteur de l\'offre peut voir les candidatures.'));
    exit;
}
$candidatures = (new CandidatureRepository())->listeParOffre($offre->getIdOffre());
?>
<?php
$titre = 'Candidatures : ' . $offre->getTitre();
require __DIR__ . '/_entete.php';
?>
    <p><a href="index.php?page=offre&id=<?= (int)$offre->getIdOffre() ?>">← Retour à l'offre</a></p>

<?php foreach ($candidatures as $c): ?>
    <fieldset>
        <legend><?= h($c->getPrenom() . ' ' . $c->getNom()) ?> (<?= h($c->getTypeProfil()) ?>) — <?= h($c->getDateCandidature()) ?></legend>
        <p>Email : <?= h($c->getEmail()) ?></p>
        <p><?= nl2br(h($c->getMotivation())) ?></p>
        <form method="post" action="src/traitement/Candidature.php" onsubmit="return confirm('Refuser cette candidature ? Le candidat sera prévenu par email.');">
            <input type="hidden" name="action" value="refuser">
            <input type="hidden" name="id_candidature" value="<?= (int)$c->getIdCandidature() ?>">
            <button type="submit">Refuser</button>
        </form>
    </fieldset>
<?php endforeach; ?>
<?php if (!$candidatures): ?><p>Aucune candidature.</p><?php endif; ?>

<?php require __DIR__ . '/_pied.php'; ?>