<?php
require_once __DIR__ . '/repositories/ClientRepository.php';
require_once __DIR__ . '/repositories/TrajetRepository.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/TrajetController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/middlewares/RoleMiddleware.php';

$pdo = Flight::get('db');

Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render("erreurs/404", array("message" => "La page demandee n'existe pas."));
});

$clientRepo = new ClientRepository($pdo);
$clientController = new ClientController($clientRepo);
$trajetRepo = new TrajetRepository($pdo);
$trajetController = new TrajetController($trajetRepo);

Flight::route('GET /', function () use ($trajetController) {
    $trajetController->listerTrajets();
});

Flight::route('GET /trajets', function () use ($trajetController) {
    $trajetController->listerTrajets();
});

Flight::route('GET /trajets/nouveau', function () use ($trajetController) {
    RoleMiddleware::verifierAccesPage(['administrateur']);
    $trajetController->creerFormulaire();
});

Flight::route('POST /trajets/nouveau', function () use ($trajetController) {
    RoleMiddleware::verifierAccesRoute(['administrateur']);
    $trajetController->creer();
});

Flight::route('GET /trajets/@id:[0-9]+', function ($id) use ($trajetController) {
    $trajetController->afficherDetail((int) $id);
});

Flight::route('GET /trajets/@id:[0-9]+/modifier', function ($id) use ($trajetController) {
    RoleMiddleware::verifierAccesPage(['administrateur']);
    $trajetController->modifierFormulaire((int) $id);
});

Flight::route('POST /trajets/@id:[0-9]+/modifier', function ($id) use ($trajetController) {
    RoleMiddleware::verifierAccesRoute(['administrateur']);
    $trajetController->modifier((int) $id);
});

Flight::route('GET /clients', function () use ($clientController) {
    RoleMiddleware::verifierAccesPage(['utilisateur', 'gestionnaire', 'administrateur']);
    $clientController->index();
});

Flight::route('GET /clients/@id:[0-9]+', function ($id) use ($clientController) {
    RoleMiddleware::verifierAccesPage(['utilisateur', 'gestionnaire', 'administrateur']);
    $clientController->detail($id);
});

Flight::route('GET /clients/create', function () use ($clientController) {
    RoleMiddleware::verifierAccesPage(['gestionnaire', 'administrateur']);
    $clientController->createForm();
});

Flight::route('POST /clients', function () use ($clientController) {
    RoleMiddleware::verifierAccesRoute(['gestionnaire', 'administrateur']);
    $clientController->store();
});

Flight::route('GET /clients/@id:[0-9]+/edit', function ($id) use ($clientController) {
    RoleMiddleware::verifierAccesPage(['gestionnaire', 'administrateur']);
    $clientController->editForm($id);
});

Flight::route('POST /clients/@id:[0-9]+/edit', function ($id) use ($clientController) {
    RoleMiddleware::verifierAccesRoute(['gestionnaire', 'administrateur']);
    $clientController->update($id);
});

Flight::route('GET /clients/@id:[0-9]+/delete', function ($id) use ($clientController) {
    RoleMiddleware::verifierAccesPage(['administrateur']);
    $clientController->confirmDelete($id);
});

Flight::route('POST /clients/@id:[0-9]+/delete', function ($id) use ($clientController) {
    RoleMiddleware::verifierAccesRoute(['administrateur']);
    $clientController->delete($id);
});

$userRepository = new UserRepository($pdo);
$authController = new AuthController($userRepository);

Flight::route('GET /inscription', [$authController, 'registerForm']);
Flight::route('POST /inscription', [$authController, 'register']);
Flight::route('GET /connexion', [$authController, 'loginForm']);
Flight::route('POST /connexion', [$authController, 'login']);
Flight::route('POST /deconnexion', [$authController, 'logout']);