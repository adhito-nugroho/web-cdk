<?php

declare(strict_types=1);

use App\Controllers\DocumentController;
use App\Controllers\HomeController;
use App\Controllers\NewsController;
use App\Controllers\ProfileController;
use App\Core\Router;

/** @var Router $router */
$router->get('/', [HomeController::class, 'index']);
$router->get('/beranda', [HomeController::class, 'index']);

$router->get('/profil', [ProfileController::class, 'index']);

$router->get('/publikasi', [NewsController::class, 'index']);
$router->get('/publikasi/berita/{slug}', [NewsController::class, 'show']);

$router->get('/publikasi/dokumen', [DocumentController::class, 'index']);
$router->get('/publikasi/dokumen/{id}/unduh', [DocumentController::class, 'download']);
