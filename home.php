<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
layout_start('Accueil');
?>
<section class="hero">
    <h1>Gestion des réclamations SNDP AGIL</h1>
    <p>Une petite application PHP permettant aux gérants de créer des réclamations et aux assistants/administrateurs de les traiter.</p>
    <a class="button primary" href="login.php">Accéder à l'espace réclamations</a>
</section>
<?php layout_end(); ?>
