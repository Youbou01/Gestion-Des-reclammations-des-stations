<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
require_role('manager');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'profile') {
        $_SESSION['user']['nom'] = trim($_POST['nom'] ?? '');
        $_SESSION['user']['prenom'] = trim($_POST['prenom'] ?? '');
        $_SESSION['user']['wilaya'] = trim($_POST['wilaya'] ?? '');
    }
    if ($action === 'delete_all') {
        write_json(COMPLAINTS_FILE, []);
        header('Location: index.php'); exit;
    }
}

$complaints = read_json(COMPLAINTS_FILE);
$stations = read_json(STATIONS_FILE);
layout_start('Espace gérant');
$user = current_user();
?>

<section class="card">
    <div class="row-between"><h2>Réclamations</h2><a class="button primary" href="add.php">+ Nouvelle</a></div>
    <div class="actions"><form method="post" onsubmit="return confirm('Supprimer toutes les réclamations ?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete_all"><button class="danger">Tout supprimer</button></form></div>
    <div class="table-wrap"><table><thead><tr><th>ID</th><th>Station</th><th>Type</th><th>Gravité</th><th>Statut</th><th>Détails</th></tr></thead><tbody>
    <?php foreach ($complaints as $c): ?><tr>
        <td><?= h($c['id']) ?></td><td><?= h($c['station']) ?></td><td><?= h($c['type']) ?></td><td><?= h($c['gravite']) ?></td><td><?= h($c['status'] ?? 'En attente') ?></td>
        <td><a href="complaint_details.php?id=<?= (int)$c['id'] ?>">Voir</a></td>
    </tr><?php endforeach; ?>
    <?php if (!$complaints): ?><tr><td colspan="6">Aucune réclamation.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php layout_end(); ?>
