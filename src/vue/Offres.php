<?php

require_once __DIR__ . '/../repository/OffreRepository.php';
require_once __DIR__ . '/../repository/CandidatureRepository.php';
$repo = new OffreRepository();
$role = $_SESSION['user_role'];
$type = in_array($_GET['type'] ?? '', OffreRepository::TYPES) ? $_GET['type'] : '';
$q = trim($_GET['q'] ?? '');
$offres = $repo->listeOuvertes($role, $type, $q);
$peutPublier = in_array($role, ['partenaire', 'alumni']);
$mesOffres = $peutPublier ? $repo->listeGeree($_SESSION['user_id']) : [];
$mesCandidatures = in_array($role, ['etudiant', 'alumni']) ? (new CandidatureRepository())->listeParUtilisateur($_SESSION['user_id']) : [];
?>
<?php
$titre = 'Offres d\'emploi, de stage et d\'alternance';
require __DIR__ . '/_entete.php';
?>

<?php if ($peutPublier): ?>
    <p><a href="index.php?page=offre_form">Publier une offre</a></p>
<?php endif; ?>

<form method="get" action="index.php">
    <input type="hidden" name="page" value="offres">
    <input type="text" name="q" value="<?= h($q) ?>" placeholder="Mot-clé, entreprise…">
    <select name="type">
        <option value="">Tous les types</option>
        <?php foreach (OffreRepository::TYPES as $t): ?>
            <option value="<?= $t ?>" <?= $t === $type ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filtrer</button>
</form>

<table border="1" cellpadding="4">
    <tr><th>Titre</th><th>Entreprise</th><th>Type</th><th>Lieu</th><th>Publiée le</th></tr>
    <?php foreach ($offres as $o): ?>
        <tr>
            <td><a href="index.php?page=offre&id=<?= (int)$o->getIdOffre() ?>"><?= h($o->getTitre()) ?></a></td>
            <td><?= h($o->getEntrepriseNom()) ?></td>
            <td><?= h($o->getTypeOffre()) ?></td>
            <td><?= h($o->getLieu()) ?></td>
            <td><?= h($o->getDatePublication()) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$offres): ?><tr><td colspan="5">Aucune offre ouverte.</td></tr><?php endif; ?>
</table>

<?php if ($peutPublier): ?>
    <h2>Les offres de mes entreprises</h2>
    <table border="1" cellpadding="4">
        <tr><th>Titre</th><th>Entreprise</th><th>Auteur</th><th>État</th><th></th></tr>
        <?php foreach ($mesOffres as $o): ?>
            <tr>
                <td><a href="index.php?page=offre&id=<?= (int)$o->getIdOffre() ?>"><?= h($o->getTitre()) ?></a></td>
                <td><?= h($o->getEntrepriseNom()) ?></td>
                <td><?= h($o->getAuteurPrenom() . ' ' . $o->getAuteurNom()) ?></td>
                <td><?= h($o->getEtat()) ?></td>
                <td><?php if ((int)$o->getIdAuteur() === (int)$_SESSION['user_id']): ?><a href="index.php?page=candidatures&id=<?= (int)$o->getIdOffre() ?>">Candidatures</a><?php endif; ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$mesOffres): ?><tr><td colspan="5">Aucune offre.</td></tr><?php endif; ?>
    </table>
<?php endif; ?>

<?php if (in_array($role, ['etudiant', 'alumni'])): ?>
    <h2>Mes candidatures</h2>
    <ul>
        <?php foreach ($mesCandidatures as $c): ?>
            <li><a href="index.php?page=offre&id=<?= (int)$c->getIdOffre() ?>"><?= h($c->getOffreTitre()) ?></a>
                — <?= $c->getStatut() === 'Refusée' ? 'non retenue' : h($c->getStatut()) ?> (<?= h($c->getDateCandidature()) ?>)</li>
        <?php endforeach; ?>
        <?php if (!$mesCandidatures): ?><li>Aucune candidature.</li><?php endif; ?>
    </ul>
<?php endif; ?>

<?php require __DIR__ . '/_pied.php'; ?>
