<?php

use App\Http\Controllers\Public\AdController;
use App\Http\Controllers\Public\CategoryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/berita/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/kategori/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/tag/{tag:slug}', [TagController::class, 'show'])->name('tags.show');
Route::get('/cari', [SearchController::class, 'index'])->name('search.index');
Route::get('/api/cari', [SearchController::class, 'suggest'])->name('search.suggest');
Route::get('/halaman/{page:slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/iklan/klik/{ad}', [AdController::class, 'click'])->name('ads.click');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
