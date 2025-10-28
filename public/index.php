<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/SupabaseClient.php';
require_once __DIR__ . '/../src/AuthController.php';
require_once __DIR__ . '/../src/TicketController.php';

session_start();

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false,
    'debug' => true,
]);

$twig->addGlobal('session', $_SESSION);

$router = new Router($twig);

$router->get('/', function($twig) {
    if (isset($_SESSION['user'])) {
        header('Location: /dashboard');
        exit;
    }
    echo $twig->render('landing.twig');
});

$router->get('/login', function($twig) {
    if (isset($_SESSION['user'])) {
        header('Location: /dashboard');
        exit;
    }
    echo $twig->render('auth/login.twig');
});

$router->get('/signup', function($twig) {
    if (isset($_SESSION['user'])) {
        header('Location: /dashboard');
        exit;
    }
    echo $twig->render('auth/signup.twig');
});

$router->get('/dashboard', function($twig) {
    if (!isset($_SESSION['user'])) {
        header('Location: /login');
        exit;
    }
    echo $twig->render('dashboard.twig', ['user' => $_SESSION['user']]);
});

$router->get('/tickets', function($twig) {
    if (!isset($_SESSION['user'])) {
        header('Location: /login');
        exit;
    }
    echo $twig->render('tickets/tickets.twig');
});

$router->get('/tickets/create', function($twig) {
    if (!isset($_SESSION['user'])) {
        header('Location: /login');
        exit;
    }
    echo $twig->render('tickets/create.twig');
});

$router->get('/tickets/:id', function($twig, $params) {
    if (!isset($_SESSION['user'])) {
        header('Location: /login');
        exit;
    }
    echo $twig->render('tickets/details.twig', ['ticket_id' => $params['id']]);
});

$router->get('/tickets/:id/edit', function($twig, $params) {
    if (!isset($_SESSION['user'])) {
        header('Location: /login');
        exit;
    }
    echo $twig->render('tickets/edit.twig', ['ticket_id' => $params['id']]);
});

// API Routes
$router->post('/api/auth/signup', [new AuthController(), 'signup']);
$router->post('/api/auth/login', [new AuthController(), 'login']);
$router->post('/api/auth/logout', [new AuthController(), 'logout']);

$router->get('/api/tickets', [new TicketController(), 'list']);
$router->post('/api/tickets', [new TicketController(), 'create']);
$router->get('/api/tickets/:id', [new TicketController(), 'get']);
$router->put('/api/tickets/:id', [new TicketController(), 'update']);
$router->delete('/api/tickets/:id', [new TicketController(), 'delete']);

$router->dispatch();
