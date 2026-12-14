<?php
require_once __DIR__ . '/repositories/ClientRepository.php';
require_once __DIR__ . '/repositories/TrajetRepository.php';
require_once __DIR__ . '/repositories/OrderRepository.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/TrajetController.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/middlewares/RoleMiddleware.php';
require_once __DIR__ . '/repositories/PasswordResetRepository.php';
require_once __DIR__ . '/repositories/AuditLogRepository.php';

$pdo = Flight::get('db');

Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render("erreurs/404", array("message" => "La page demandee n'existe pas."));
});

$clientRepo = new ClientRepository($pdo);
$clientController = new ClientController($clientRepo);
$trajetRepo = new TrajetRepository($pdo);
$trajetController = new TrajetController($trajetRepo);
$orderRepo = new OrderRepository($pdo);
$orderController = new OrderController($orderRepo);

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

Flight::route('GET /ma-commande', function () use ($orderController) {
    RoleMiddleware::verifierAccesPage(['utilisateur']);
    $orderController->afficherMaCommande();
});

Flight::route('POST /orders/ajout', function () use ($orderController) {
    RoleMiddleware::verifierAccesRoute(['utilisateur']);
    $orderController->ajoutOrder();
});

Flight::route('POST /orders/lignes/@id:[0-9]+', function ($id) use ($orderController) {
    RoleMiddleware::verifierAccesRoute(['utilisateur']);
    $orderController->modifierLigne((int) $id);
});

Flight::route('POST /orders/lignes/@id:[0-9]+/supprimer', function ($id) use ($orderController) {
    RoleMiddleware::verifierAccesRoute(['utilisateur']);
    $orderController->supprimerLigne((int) $id);
});

Flight::route('GET /admin/reservations', function () use ($orderController) {
    RoleMiddleware::verifierAccesPage(['administrateur']);
    $orderController->listerAValider();
});

Flight::route('POST /admin/orders/@id:[0-9]+/valider', function ($id) use ($orderController) {
    RoleMiddleware::verifierAccesRoute(['administrateur']);
    $orderController->validOrder((int) $id);
});

Flight::route('POST /admin/orders/@id:[0-9]+/refuser', function ($id) use ($orderController) {
    RoleMiddleware::verifierAccesRoute(['administrateur']);
    $orderController->refuserOrder((int) $id);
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

$userRepository    = new UserRepository($pdo);
$passwordResetRepo = new PasswordResetRepository($pdo);
$auditLogRepo      = new AuditLogRepository($pdo);
$authController    = new AuthController($userRepository, $passwordResetRepo, $auditLogRepo);

Flight::route('GET /inscription', [$authController, 'registerForm']);
Flight::route('POST /inscription', [$authController, 'register']);
Flight::route('GET /connexion', [$authController, 'loginForm']);
Flight::route('POST /connexion', [$authController, 'login']);
Flight::route('POST /deconnexion', [$authController, 'logout']);

Flight::route('GET /mot-de-passe-oublie', [$authController, 'showForgotPassword']);
Flight::route('POST /mot-de-passe-oublie', [$authController, 'handleForgotPassword']);

Flight::route('GET /reinitialiser-mot-de-passe', [$authController, 'showResetPassword']);
Flight::route('POST /reinitialiser-mot-de-passe', [$authController, 'handleResetPassword']);

Flight::route('POST /reinitialiser-mot-de-passe', [$authController, 'handleResetPassword']);

Flight::route('GET /verifier-email', [$authController, 'verifyEmail']);
