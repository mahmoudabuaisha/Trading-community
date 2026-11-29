<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\StoreController;
use App\Models\Book;
use App\Models\Design;
use App\Models\Lesson;
use App\Models\StoreItem;
use Illuminate\Support\Facades\Route;

/*
| The Vue SPA owns every non-API URL. `password.reset` only exists so the
| reset email can build a link to the SPA's reset screen.
*/

Route::view('/reset-password/{token}', 'app')->name('password.reset');

// The ads.txt file AdSense looks for at the site's root (only once ADSENSE_CLIENT is set).
Route::get('/ads.txt', function () {
    $client = (string) config('services.adsense.client');
    abort_unless(str_starts_with($client, 'ca-pub-'), 404);

    return response('google.com, '.substr($client, 3).", DIRECT, f08c47fec0942fa0\n", 200, ['Content-Type' => 'text/plain']);
});

// "Sign in with Google" (off until GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET are set).
Route::middleware('throttle:20,1')->group(function (): void {
    Route::get('/auth/google', [GoogleController::class, 'redirect']);
    Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
});

Route::get('/media/'.Lesson::IMAGE_DIRECTORY.'/{file}', [LessonController::class, 'image'])->where('file', '[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp)');
Route::get('/media/'.StoreItem::IMAGE_DIRECTORY.'/{file}', [StoreController::class, 'image'])->where('file', '[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp)');
Route::get('/media/'.Book::COVER_DIRECTORY.'/{file}', [BookController::class, 'cover'])->where('file', '[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp)');
Route::get('/media/'.Design::IMAGE_DIRECTORY.'/{file}', [DesignController::class, 'background'])->where('file', '[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp)');
Route::get('/media/'.StoreItem::THEME_DIRECTORY.'/{file}', [StoreController::class, 'themeImage'])->where('file', '[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp)');
Route::get('/media/{directory}/{file}', [PortfolioController::class, 'media'])->where('directory', 'vision|portfolio|days')->where('file', '[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp)');

Route::view('/{any?}', 'app')->where('any', '^(?!api|sanctum|up|build|storage|media).*$');
