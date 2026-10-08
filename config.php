<?php
declare(strict_types=1);

session_start();

const DATA_DIR = __DIR__ . '/data';
const USERS_FILE = DATA_DIR . '/users.json';
const COMPLAINTS_FILE = DATA_DIR . '/reclamations.json';
const STATIONS_FILE = DATA_DIR . '/stations.json';
const UPLOAD_DIR = __DIR__ . '/uploads';
const MAX_UPLOAD_SIZE = 2 * 1024 * 1024;

foreach ([DATA_DIR, UPLOAD_DIR] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
