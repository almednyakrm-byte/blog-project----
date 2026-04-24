<?php

// use App\Http\Controllers\Api\PostController; // <-- تم التصحيح
use App\Http\Controllers\PostController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// مسار dashboard مؤقت (يعيد التوجيه إلى posts)
Route::get('/dashboard', function () {
    return redirect('/posts');
})->name('dashboard');

// جميع مسارات المقالات
Route::resource('posts', PostController::class);

require __DIR__ . '/auth.php';
