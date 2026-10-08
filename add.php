<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
require_role('manager');

$stations = read_json(STATIONS_FILE);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nom = trim($_POST['nom'] ?? ''); $prenom = trim($_POST['prenom'] ?? '');
    $wilaya = trim($_POST['wilaya'] ?? ''); $station = trim($_POST['station'] ?? '');
    $type = trim($_POST['type'] ?? ''); $gravite = trim($_POST['gravite'] ?? ''); $description = trim($_POST['description'] ?? '');
    if (!$nom || !$prenom || !$wilaya || !$station || !$type || !$gravite || !$description) $errors[] = 'Tous les champs sont obligatoires.';
    if (!$errors) {
        $all = read_json(COMPLAINTS_FILE);
        $c = ['id'=>next_id($all),'nom'=>$nom,'prenom'=>$prenom,'wilaya'=>$wilaya,'station'=>$station,'type'=>$type,'gravite'=>$gravite,'description'=>$description,'status'=>'En attente','details_assistant'=>'','history'=>[]];
        add_history($c, 'Réclamation ajoutée par le gérant');
        $all[] = $c; write_json(COMPLAINTS_FILE, $all);
        header('Location: index.php'); exit;
    }
}
layout_start('Nouvelle réclamation');
?>
<section class="card form-card"><h1>Nouvelle réclamation</h1>
<?php foreach ($errors as $e): ?><div class="alert error"><?= h($e) ?></div><?php endforeach; ?>
<form method="post">
<?= csrf_field() ?>
<div class="grid two"><label>Nom<input name="nom" value="<?= h($_POST['nom'] ?? current_user()['nom'] ?? '') ?>" required></label><label>Prénom<input name="prenom" value="<?= h($_POST['prenom'] ?? current_user()['prenom'] ?? '') ?>" required></label></div>
<div class="grid two"><label>Wilaya<input name="wilaya" value="<?= h($_POST['wilaya'] ?? current_user()['wilaya'] ?? '') ?>" required></label><label>Station<select name="station" required><option value="">Choisir</option><?php foreach($stations as $s): ?><option <?= ($_POST['station'] ?? '') === $s['nom'] ? 'selected' : '' ?>><?= h($s['nom']) ?></option><?php endforeach; ?></select></label></div>
<div class="grid two"><label>Type<select name="type"><option>Panne</option><option>Retard</option><option>Problème technique</option><option>Problème mécanique</option><option>Problème lié aux huiles</option><option>Autre</option></select></label><label>Gravité<select name="gravite"><option>Faible</option><option>Moyenne</option><option>Élevée</option></select></label></div>
<label>Description<textarea name="description" rows="6" required><?= h($_POST['description'] ?? '') ?></textarea></label>
<div class="actions"><button class="primary">Ajouter</button><a class="button" href="index.php">Annuler</a></div>
</form></section>
<?php layout_end(); ?>
