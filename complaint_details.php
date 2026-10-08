<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
require_role('manager','assistant','administrator');
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $c=$id?find_complaint($id):null;
if(!$c){http_response_code(404);layout_start('Introuvable');echo '<section class="card"><h1>Réclamation introuvable</h1></section>';layout_end();exit;}
layout_start('Détails');
?>
<section class="card"><div class="row-between"><h1>Réclamation #<?=h($c['id'])?></h1><a class="button" href="javascript:history.back()">Retour</a></div><div class="details-grid">
<p><strong>Gérant :</strong> <?=h(($c['nom']??'').' '.($c['prenom']??''))?></p><p><strong>Wilaya :</strong> <?=h($c['wilaya']??'')?></p><p><strong>Station :</strong> <?=h($c['station']??'')?></p><p><strong>Type :</strong> <?=h($c['type']??'')?></p><p><strong>Gravité :</strong> <?=h($c['gravite']??'')?></p><p><strong>Statut :</strong> <?=h($c['status']??'En attente')?></p><p><strong>Priorité :</strong> <?=h($c['priorite']??'Non définie')?></p></div><h2>Description</h2><p class="description"><?=nl2br(h($c['description']??''))?></p><h2>Réponse de l’assistant</h2><p class="description"><?=nl2br(h($c['details_assistant']??'Aucune réponse.'))?></p><h2>Historique</h2><ul class="history"><?php foreach(($c['history']??[]) as $event): ?><li><strong><?=h($event['date']??'')?></strong> — <?=h($event['action']??'')?></li><?php endforeach;?></ul></section>
<?php layout_end(); ?>
