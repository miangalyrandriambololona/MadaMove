<?php

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ClientRepository.php';
require_once __DIR__ . '/controllers/ClientController.php';

$pdo = Flight::get('db');
$clientRepo = new ClientRepository($pdo);
$clientController = new ClientController($clientRepo);

Flight::route('GET /hello', function () {
    $controller = new AuthController();
    $controller->hello();
});

Flight::route('GET /', function () use ($clientController) {
    $clientController->index();
});
Flight::route('GET /clients/nouveau', function () use ($clientController) {
    $clientController->formulaireCreation();
});

Flight::route('POST /clients', function () use ($clientController) {
    $clientController->enregistrerCreation();
});
Flight::route('GET /clients', function () use ($clientController) {
    $clientController->index();
});

Flight::route('GET /clients/@id', function ($id) use ($clientController) {
    $clientController->detail($id);
});

Flight::route('GET /test-session', function () {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['utilisateur'] = array(
        'id' => 1,
        'role' => 'gestionnaire'
    );
    Flight::redirect('/clients');
});
Flight::route("GET /clients/@id/modifier", array($clientController, "formulaireModification"));
Flight::route("POST /clients/@id/modifier", array($clientController, "enregistrerModification"));
Flight::route("POST /clients/@id/supprimer", array($clientController, "supprimer"));