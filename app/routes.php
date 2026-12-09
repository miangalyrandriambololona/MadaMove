<?php
require_once __DIR__ . '/repositories/ClientRepository.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/repositories/UserRepository.php';

$pdo = Flight::get('db');

Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render("erreurs/404", array("message" => "La page demandee n'existe pas."));
});


$clientRepo = new ClientRepository($pdo);
$clientController = new ClientController($clientRepo);

Flight::route('GET /', function () use ($clientController) {
    $clientController->index();
});
Flight::route('GET /clients', function () use ($clientController) {
    $clientController->index();
});

Flight::route('GET /clients/@id:[0-9]+', function ($id) use ($clientController) {
    $clientController->detail($id);
});
Flight::route('GET /clients/create', [$clientController, 'createForm']);
Flight::route('POST /clients', [$clientController, 'store']);

Flight::route('GET /clients/@id/edit', [$clientController, 'editForm']);
Flight::route('POST /clients/@id/edit', [$clientController, 'update']);

Flight::route('GET /clients/@id/delete', [$clientController, 'confirmDelete']);
Flight::route('POST /clients/@id/delete', [$clientController, 'delete']);



$userRepository = new UserRepository($pdo);
$authController = new AuthController($userRepository);

Flight::route('GET /inscription', [$authController, 'registerForm']);
Flight::route('POST /inscription', [$authController, 'register']);
Flight::route('GET /connexion', [$authController, 'loginForm']);
Flight::route('POST /connexion', [$authController, 'login']);

Flight::route('POST /deconnexion', [$authController, 'logout']);