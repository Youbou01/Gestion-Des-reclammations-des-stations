<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
require_role('administrator');
$complaints=read_json(COMPLAINTS_FILE);
if($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf(); $action=$_POST['action']??'';
    if($action==='delete') { $id=(int)$_POST['id']; $complaints=array_values(array_filter($complaints,fn($c)=>(int)$c['id']!==$id)); write_json(COMPLAINTS_FILE,$complaints); header('Location: admin.php'); exit; }
    if($action==='priority') { foreach($complaints as &$c){if((int)$c['id']===(int)$_POST['id']){$c['priorite']=$_POST['priorite'];add_history($c,'Priorité mise à jour : '.$c['priorite']);break;}}unset($c);write_json(COMPLAINTS_FILE,$complaints);header('Location: admin.php');exit; }
}
layout_start('Administration');
?>
<section class="card"><h1>Administration</h1><div class="stats"><div><strong><?=count($complaints)?></strong><span>Total</span></div><div><strong><?=count(array_filter($complaints,fn($c)=>($c['status']??'En attente')==='En attente'))?></strong><span>En attente</span></div><div><strong><?=count(array_filter($complaints,fn($c)=>($c['status']??'')==='Résolu'))?></strong><span>Résolues</span></div></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Gérant</th><th>Station</th><th>Type</th><th>Gravité</th><th>Statut</th><th>Priorité</th><th>Actions</th></tr></thead><tbody>
<?php foreach($complaints as $c): ?><tr><td><?=h($c['id'])?></td><td><?=h(($c['nom']??'').' '.($c['prenom']??''))?></td><td><?=h($c['station'])?></td><td><?=h($c['type'])?></td><td><?=h($c['gravite'])?></td><td><?=h($c['status']??'En attente')?></td><td><form class="inline" method="post"><?=csrf_field()?><input type="hidden" name="action" value="priority"><input type="hidden" name="id" value="<?=h($c['id'])?>"><select name="priorite"><option <?=($c['priorite']??'Moyenne')==='Basse'?'selected':''?>>Basse</option><option <?=($c['priorite']??'Moyenne')==='Moyenne'?'selected':''?>>Moyenne</option><option <?=($c['priorite']??'Moyenne')==='Haute'?'selected':''?>>Haute</option></select><button>OK</button></form></td><td><a href="complaint_details.php?id=<?=h($c['id'])?>">Voir</a> <form class="inline" method="post" onsubmit="return confirm('Supprimer cette réclamation ?')"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=h($c['id'])?>"><button class="danger">Supprimer</button></form></td></tr><?php endforeach;?>
<?php if(!$complaints): ?><tr><td colspan="8">Aucune réclamation.</td></tr><?php endif;?></tbody></table></div></section>
<?php layout_end(); ?>
