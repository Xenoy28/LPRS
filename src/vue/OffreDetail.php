<?php

require_once __DIR__ . '/../repository/OffreRepository.php';
require_once __DIR__ . '/../repository/CandidatureRepository.php';
$repo = new OffreRepository();
$o = $repo->getById((int)($_GET['id'] ?? 0));
if (!$o || !$repo->peutConsulter($o, $_SESSION['user_id'], $_SESSION['user_role'])) {
    header('Location: index.php?page=offres&erreur=' . urlencode('Offre introuvable.'));
    exit;
}
$estAuteur = (int)$o->getIdAuteur() === (int)$_SESSION['user_id'];
$peutPostuler = in_array($_SESSION['user_role'], ['etudiant', 'alumni']);
$dejaPostule = $peutPostuler && (new CandidatureRepository())->existe($o->getIdOffre(), $_SESSION['user_id']);
?>
<?php
$titre = $o->getTitre();
require __DIR__ . '/_entete.php';
?>

    <p>
        <?= h($o->getTypeOffre()) ?> chez
        <?php if ($o->getIdEntreprise()): ?><a href="index.php?page=entreprise&id=<?= (int)$o->getIdEntreprise() ?>"><?= h($o->getEntrepriseNom()) ?></a><?php endif; ?>
        — <strong><?= h($o->getEtat()) ?></strong>
    </p>
    <p>Lieu : <?= h($o->getLieu()) ?> | Salaire : <?= $o->getSalaire() !== null ? h($o->getSalaire()) . ' €' : 'non précisé' ?></p>
    <p>Publiée le <?= h($o->getDatePublication()) ?><?= $o->getDateExpiration() ? ', jusqu\'au ' . h($o->getDateExpiration()) : '' ?>
        par <?= h($o->getAuteurPrenom() . ' ' . $o->getAuteurNom()) ?></p>
    <p>Public visé : <?= h(OffreRepository::CIBLES[$o->getProfilCible()] ?? $o->getProfilCible()) ?></p>

    <h2>Description</h2>
    <p><?= nl2br(h($o->getDescription())) ?></p>
    <h2>Missions</h2>
    <p><?= nl2br(h($o->getMissions())) ?></p>

<?php if ($peutPostuler): ?>
    <h2>Postuler</h2>
    <?php if ($dejaPostule): ?>
        <p>Vous avez déjà postulé à cette offre.</p>
    <?php elseif ($o->getEtat() !== 'Ouverte'): ?>
        <p>Cette offre est clôturée : il n'est plus possible de postuler.</p>
    <?php else: ?>
        <form method="post" action="src/traitement/Candidature.php">
            <input type="hidden" name="action" value="postuler">
            <input type="hidden" name="id_offre" value="<?= (int)$o->getIdOffre() ?>">
            <p>Votre motivation<br><textarea name="motivation" rows="6" cols="60" required></textarea></p>
            <p><button type="submit">Envoyer ma candidature</button></p>
        </form>
    <?php endif; ?>
<?php endif; ?>

<?php if ($estAuteur): ?>
    <h2>Gestion de l'offre</h2>
    <p>
        <a href="index.php?page=offre_form&id=<?= (int)$o->getIdOffre() ?>">Modifier</a> |
        <a href="index.php?page=candidatures&id=<?= (int)$o->getIdOffre() ?>">Voir les candidatures</a>
    </p>
    <form method="post" action="src/traitement/Offre.php">
        <input type="hidden" name="action" value="etat">
        <input type="hidden" name="id_offre" value="<?= (int)$o->getIdOffre() ?>">
        <?php if ($o->getEtat() === 'Ouverte'): ?>
            <input type="hidden" name="etat" value="Clôturée">
            <button type="submit">Bloquer les candidatures (clôturer)</button>
        <?php else: ?>
            <input type="hidden" name="etat" value="Ouverte">
            <button type="submit">Rouvrir l'offre</button>
        <?php endif; ?>
    </form>
<?php endif; ?>

    <p><a href="index.php?page=offres">← Retour aux offres</a></p>

<?php require __DIR__ . '/_pied.php'; ?>