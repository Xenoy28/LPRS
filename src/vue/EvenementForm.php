<?php
require_once __DIR__ . '/../repository/EvenementRepository.php';
$repo = new EvenementRepository();
$id = (int)($_GET['id'] ?? 0);
$e = $id ? $repo->getById($id) : new Evenement();
if ($id && (!$e || !$repo->estOrganisateur($id, $_SESSION['user_id']))) {
    header('Location: index.php?page=evenements&erreur=' . urlencode('Seuls les organisateurs peuvent modifier l\'événement.'));
    exit;
}
// "2026-11-05 14:30:00" => "2026-11-05T14:30" (champ datetime-local)
$champDate = function ($d) { return $d ? date('Y-m-d\TH:i', strtotime($d)) : ''; };
?>
<?php
$titre = $id ? 'Modifier l\'événement' : 'Proposer un événement';
require __DIR__ . '/_entete.php';
?>
<?php if (!$id && $_SESSION['user_role'] === 'etudiant'): ?>
    <p>Un événement créé par un étudiant n'est publié que si un professeur fait partie des organisateurs : vous pourrez en ajouter un après la création.</p>
<?php endif; ?>

<form method="post" action="src/traitement/Evenement.php">
    <input type="hidden" name="action" value="<?= $id ? 'modifier' : 'creer' ?>">
    <input type="hidden" name="id_evenement" value="<?= $id ?>">
    <p>Titre <input type="text" name="titre" value="<?= h($e->getTitre()) ?>" required></p>
    <p>Type d'événement (libre) <input type="text" name="type_evenement" value="<?= h($e->getTypeEvenement()) ?>" required></p>
    <p>Description<br><textarea name="description" rows="5" cols="60" required><?= h($e->getDescription()) ?></textarea></p>
    <p>Début <input type="datetime-local" name="date_debut" value="<?= h($champDate($e->getDateDebut())) ?>" required></p>
    <p>Fin (facultatif) <input type="datetime-local" name="date_fin" value="<?= h($champDate($e->getDateFin())) ?>"></p>
    <p>Lieu (adresse) <input type="text" name="lieu" value="<?= h($e->getLieu()) ?>" required></p>
    <p>Nombre de places (vide = illimité) <input type="number" min="1" name="nombre_places" value="<?= h($e->getNombrePlaces()) ?>"></p>
    <p>Éléments requis (si nécessaire)<br><textarea name="elements_requis" rows="3" cols="60"><?= h($e->getElementsRequis()) ?></textarea></p>
    <p><button type="submit">Enregistrer</button></p>
</form>

<?php require __DIR__ . '/_pied.php'; ?>

