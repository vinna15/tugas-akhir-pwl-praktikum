<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// middleware untuk memastikan hanya pengguna yang sudah login yang bisa akses
Route::middleware('auth')->group(function () {
    // lihat
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    
    //print
    Route::get('/books/print', [BookController::class, 'print'])->name('books.print');
    Route::get('/students/print', [StudentController::class, 'print'])->name('students.print');
    
    //export
    Route::get('/books/export', [BookController::class, 'export'])->name('books.export');
    Route::post('/books/import', [BookController::class, 'import'])->name('books.import');
    Route::get('/students/export', [StudentController::class, 'export'])->name('students.export');
    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');

    // tambah
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');

    // edit
    Route::get('/books/{id}', [BookController::class, 'edit'])->name('books.edit');
    Route::patch('/books/{id}', [BookController::class, 'update'])->name('books.update');
    Route::get('/students/{id}', [StudentController::class, 'edit'])->name('students.edit');
    Route::patch('/students/{id}', [StudentController::class, 'update'])->name('students.update');

    //hapus
    Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.delete');
    Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.delete');

});

require __DIR__.'/auth.php';
