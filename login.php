<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

if (current_user()) redirect_for_role(current_user()['role']);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $users = read_json(USERS_FILE);
    $found = null;
    foreach ($users as $user) {
        if (strtolower($user['email'] ?? '') === $email) { $found = $user; break; }
    }
    if ($found && password_verify($password, $found['password'])) {
        session_regenerate_id(true);
        unset($found['password']);
        $_SESSION['user'] = $found;
        redirect_for_role($found['role']);
    }
    $error = 'Email ou mot de passe incorrect.';
}

layout_start('Connexion');
?>
<section class="auth-card">
    <h1>Connexion</h1>
    <?php if ($error): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>Email<input type="email" name="email" required autocomplete="email"></label>
        <label>Mot de passe<input type="password" name="password" required autocomplete="current-password"></label>
        <button class="primary" type="submit">Se connecter</button>
    </form>
    <p class="muted">Utilisez un des comptes de démonstration indiqués dans README.md.</p>
</section>
<?php layout_end(); ?>
