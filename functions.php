<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function read_json(string $file, array $default = []): array {
    if (!is_file($file)) return $default;
    $raw = file_get_contents($file);
    if ($raw === false || trim($raw) === '') return $default;
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $default;
}

function write_json(string $file, array $data): void {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false || file_put_contents($file, $json, LOCK_EX) === false) {
        throw new RuntimeException('Impossible d\'enregistrer les données.');
    }
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . h($_SESSION['csrf_token']) . '">';
}

function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Jeton CSRF invalide.');
    }
}

function require_role(string ...$roles): void {
    if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], $roles, true)) {
        header('Location: login.php');
        exit;
    }
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function redirect_for_role(string $role): never {
    $routes = [
        'manager' => 'index.php',
        'assistant' => 'assistant.php',
        'administrator' => 'admin.php',
    ];
    header('Location: ' . ($routes[$role] ?? 'login.php'));
    exit;
}

function next_id(array $items): int {
    $max = 0;
    foreach ($items as $item) $max = max($max, (int)($item['id'] ?? 0));
    return $max + 1;
}

function find_complaint(int $id): ?array {
    foreach (read_json(COMPLAINTS_FILE) as $complaint) {
        if ((int)($complaint['id'] ?? 0) === $id) return $complaint;
    }
    return null;
}

function add_history(array &$complaint, string $action): void {
    $complaint['history'] ??= [];
    $complaint['history'][] = [
        'date' => date('Y-m-d H:i'),
        'action' => $action,
    ];
}

function layout_start(string $title): void {
    $user = current_user();
    ?>
    <!doctype html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= h($title) ?> - SNDP AGIL</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <header class="topbar">
        <a class="brand" href="home.php">SNDP <span>AGIL</span></a>
        <?php if ($user): ?>
            <nav>
                <?php if ($user['role'] === 'manager'): ?><a href="index.php">Gérant</a><?php endif; ?>
                <?php if ($user['role'] === 'assistant'): ?><a href="assistant.php">Assistant</a><?php endif; ?>
                <?php if ($user['role'] === 'administrator'): ?><a href="admin.php">Administration</a><?php endif; ?>
                <form class="inline" action="logout.php" method="post">
                    <?= csrf_field() ?><button class="link-button">Déconnexion</button>
                </form>
            </nav>
        <?php endif; ?>
    </header>
    <main class="page">
    <?php
}

function layout_end(): void {
    echo '</main><footer>SNDP AGIL — Gestion des réclamations</footer></body></html>';
}
