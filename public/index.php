<?php

declare(strict_types=1);

use App\Controller\AdminController;
use App\Controller\AuthorityController;
use App\Controller\DashboardController;
use App\Controller\ErrorController;
use App\Controller\MapController;
use App\Controller\NoticeController;
use App\Controller\PageController;
use App\Controller\SecurityController;
use App\Http\HttpException;
use App\Http\Request;
use App\Routing;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$request = Request::fromGlobals();
$routing = new Routing();

// All application routes live here (see PLAN.md section 4).
$routing->get('/', MapController::class, 'index');
$routing->get('/notices', NoticeController::class, 'index');
$routing->get('/notices/{id}', NoticeController::class, 'show');
$routing->get('/authorities/{id}', AuthorityController::class, 'show');
$routing->get('/about', PageController::class, 'about');
$routing->get('/login', SecurityController::class, 'login');
$routing->post('/login', SecurityController::class, 'login');
$routing->get('/register', SecurityController::class, 'register');
$routing->post('/register', SecurityController::class, 'register');
$routing->get('/saved', DashboardController::class, 'index');
$routing->get('/admin', AdminController::class, 'index');

// Central error handling: HttpException -> its status + error view, anything else -> 500.
try {
    $routing->dispatch($request);
} catch (HttpException $exception) {
    (new ErrorController($request))->http($exception);
} catch (Throwable $throwable) {
    error_log((string) $throwable);
    (new ErrorController($request))->internal();
}
