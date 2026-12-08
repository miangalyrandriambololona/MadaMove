<?php

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/config.php';
$cheminBase = $config['chemin_base_sqlite'];

$connexion = new PDO('sqlite:' . $cheminBase);
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$connexion->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
$connexion->exec('PRAGMA foreign_keys = ON;');

Flight::set('db', $connexion);
Flight::set('flight.views.path', __DIR__ . '/views');

function db()
{
    return Flight::get('db');
}

require_once __DIR__ . '/routes.php';

Flight::start();