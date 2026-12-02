<?php
use App\Http\Controllers\Api\Web\Frontoffice\HomeController;
use App\Http\Controllers\Api\Web\Frontoffice\OneSlugController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');
 
Route::get('/{slug}', [OneSlugController::class, 'show'])->name('pages.show');

Route::get('/authors/{slug}', [OneSlugController::class, 'author'])
    ->where('slug', '[a-zA-Z0-9-]+')
    ->name('authors.show');

Route::get('/tags/{slug}', [OneSlugController::class, 'tag'])
    ->where('slug', '[a-zA-Z0-9-]+')
    ->name('tags.show');