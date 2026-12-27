<?php

declare(strict_types=1);

use App\Controllers\AdminAccountController;
use App\Controllers\AdminAuthController;
use App\Controllers\AdminCategoryController;
use App\Controllers\AdminDashboardController;
use App\Controllers\AdminDocumentController;
use App\Controllers\AdminNewsController;
use App\Controllers\AdminStatisticController;
use App\Controllers\DocumentController;
use App\Controllers\HomeController;
use App\Controllers\MediaController;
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

// Media gambar unggahan panel admin (berkas disimpan di luar document root).
$router->get('/media/images/{file}', [MediaController::class, 'image']);

// Panel admin: autentikasi.
$router->get('/admin/login', [AdminAuthController::class, 'loginForm']);
$router->post('/admin/login', [AdminAuthController::class, 'login']);
$router->post('/admin/logout', [AdminAuthController::class, 'logout']);

// Panel admin: dashboard.
$router->get('/admin', [AdminDashboardController::class, 'index']);

// Panel admin: berita.
$router->get('/admin/berita', [AdminNewsController::class, 'index']);
$router->get('/admin/berita/tambah', [AdminNewsController::class, 'create']);
$router->post('/admin/berita', [AdminNewsController::class, 'store']);
$router->get('/admin/berita/{id}/ubah', [AdminNewsController::class, 'edit']);
$router->post('/admin/berita/{id}', [AdminNewsController::class, 'update']);
$router->get('/admin/berita/{id}/pratinjau', [AdminNewsController::class, 'preview']);
$router->get('/admin/berita/{id}/hapus', [AdminNewsController::class, 'confirmDelete']);
$router->post('/admin/berita/{id}/hapus', [AdminNewsController::class, 'destroy']);

// Panel admin: kategori berita.
$router->get('/admin/kategori', [AdminCategoryController::class, 'index']);
$router->get('/admin/kategori/tambah', [AdminCategoryController::class, 'create']);
$router->post('/admin/kategori', [AdminCategoryController::class, 'store']);
$router->get('/admin/kategori/{id}/ubah', [AdminCategoryController::class, 'edit']);
$router->post('/admin/kategori/{id}', [AdminCategoryController::class, 'update']);
$router->get('/admin/kategori/{id}/hapus', [AdminCategoryController::class, 'confirmDelete']);
$router->post('/admin/kategori/{id}/hapus', [AdminCategoryController::class, 'destroy']);

// Panel admin: dokumen.
$router->get('/admin/dokumen', [AdminDocumentController::class, 'index']);
$router->get('/admin/dokumen/tambah', [AdminDocumentController::class, 'create']);
$router->post('/admin/dokumen', [AdminDocumentController::class, 'store']);
$router->get('/admin/dokumen/{id}/ubah', [AdminDocumentController::class, 'edit']);
$router->post('/admin/dokumen/{id}', [AdminDocumentController::class, 'update']);
$router->get('/admin/dokumen/{id}/hapus', [AdminDocumentController::class, 'confirmDelete']);
$router->post('/admin/dokumen/{id}/hapus', [AdminDocumentController::class, 'destroy']);

// Panel admin: statistik.
$router->get('/admin/statistik', [AdminStatisticController::class, 'index']);
$router->get('/admin/statistik/tambah', [AdminStatisticController::class, 'create']);
$router->post('/admin/statistik', [AdminStatisticController::class, 'store']);
$router->get('/admin/statistik/{id}/ubah', [AdminStatisticController::class, 'edit']);
$router->post('/admin/statistik/{id}', [AdminStatisticController::class, 'update']);
$router->get('/admin/statistik/{id}/hapus', [AdminStatisticController::class, 'confirmDelete']);
$router->post('/admin/statistik/{id}/hapus', [AdminStatisticController::class, 'destroy']);

// Panel admin: akun admin (khusus Super Admin).
$router->get('/admin/akun', [AdminAccountController::class, 'index']);
$router->get('/admin/akun/tambah', [AdminAccountController::class, 'create']);
$router->post('/admin/akun', [AdminAccountController::class, 'store']);
$router->get('/admin/akun/{id}/ubah', [AdminAccountController::class, 'edit']);
$router->post('/admin/akun/{id}', [AdminAccountController::class, 'update']);
