<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/config.php';
$cheminBase = $config['chemin_base_sqlite'];

$connexion = new PDO('sqlite:' . $cheminBase, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

$connexion->exec('PRAGMA foreign_keys = ON;');

Flight::set('db', $connexion);

function db(): PDO
{
    return Flight::get('db');
}

require __DIR__ . '/routes.php';