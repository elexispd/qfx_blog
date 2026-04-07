<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Livewire\Admin\Articles\Create;
use App\Livewire\Admin\Articles\Edit;
use App\Livewire\Admin\Articles\Index;
use App\Livewire\Admin\Newsletters\Broadcast;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/newsletter', [PageController::class, 'newsletter'])->name('newsletter');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'post'])->name('post.show');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::post('/newsletter/subscribe', [PageController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');
Route::get('/newsletter/unsubscribe/{subscriber}', [PageController::class, 'unsubscribeNewsletter'])
    ->middleware('signed')
    ->name('newsletter.unsubscribe');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [PageController::class, 'admin'])->name('dashboard');
    Route::get('/articles', Index::class)->name('articles.index');
    Route::get('/articles/create', Create::class)->name('articles.create');
    Route::get('/articles/{article}/edit', Edit::class)->name('articles.edit');
    Route::get('/newsletters', App\Livewire\Admin\Newsletters\Index::class)->name('newsletters.index');
    Route::get('/newsletters/create', App\Livewire\Admin\Newsletters\Create::class)->name('newsletters.create');
    Route::get('/newsletters/{newsletter}/edit', App\Livewire\Admin\Newsletters\Edit::class)->name('newsletters.edit');
    Route::get('/newsletters/broadcast', Broadcast::class)->name('newsletters.broadcast');

    Route::get('/categories', App\Livewire\Admin\Categories\Index::class)->name('categories.index');
    Route::get('/contacts', App\Livewire\Admin\Contacts\Index::class)->name('contacts.index');
});



Route::get('/clearconfig', function () {
    try {
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        
        // Skip storage:link if it fails (already exists or exec disabled)
        try {
            if (!file_exists(public_path('storage'))) {
                Artisan::call('storage:link');
            }
        } catch (\Exception $e) {
            // Ignore storage link errors
        }

        return response()->json([
            'status' => true,
            'message' => 'Config, cache, views, and routes cleared successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});
