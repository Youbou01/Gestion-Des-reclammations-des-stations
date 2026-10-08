<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
require_role('assistant');
$complaints = read_json(COMPLAINTS_FILE);
$error='';
$statuses=['En attente','En cours','Vérifié','Transmis à l’administrateur','Résolu'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $id=(int)($_POST['id']??0); $updated=false;
    foreach($complaints as &$c) {
        if((int)$c['id']===$id) {
            $status=$_POST['status']??'En attente';
            if(!in_array($status,$statuses,true)) { $error='Statut invalide.'; break; }
            $details=trim($_POST['details']??'');
            if($details==='') { $error='Les détails sont obligatoires.'; break; }
            $c['details_assistant']=$details; $c['status']=$status; add_history($c,'Mise à jour par l’assistant : '.$status); $updated=true; break;
        }
    }
    unset($c);
    if(!$error && $updated) { write_json(COMPLAINTS_FILE,$complaints); header('Location: assistant.php'); exit; }
    if(!$updated && !$error) $error='Réclamation introuvable.';
}
layout_start('Espace assistant');
?>
<section class="card"><h1>Traitement des réclamations</h1><?php if($error): ?><div class="alert error"><?=h($error)?></div><?php endif; ?><div class="table-wrap"><table><thead><tr><th>ID</th><th>Station</th><th>Type</th><th>Gravité</th><th>Description</th><th>Statut</th><th>Traitement</th></tr></thead><tbody>
<?php foreach($complaints as $c): ?><tr><td><?=h($c['id'])?></td><td><?=h($c['station'])?></td><td><?=h($c['type'])?></td><td><?=h($c['gravite'])?></td><td><?=h($c['description'])?></td><td><?=h($c['status']??'En attente')?></td><td><form method="post"><?=csrf_field()?><input type="hidden" name="id" value="<?=h($c['id'])?>"><textarea name="details" rows="3" required><?=h($c['details_assistant']??'')?></textarea><select name="status"><?php foreach($statuses as $s): ?><option value="<?=h($s)?>" <?=($c['status']??'En attente')===$s?'selected':''?>><?=h($s)?></option><?php endforeach;?></select><button class="primary">Mettre à jour</button></form></td></tr><?php endforeach; ?>
<?php if(!$complaints): ?><tr><td colspan="7">Aucune réclamation.</td></tr><?php endif; ?></tbody></table></div></section>
<?php layout_end(); ?>
