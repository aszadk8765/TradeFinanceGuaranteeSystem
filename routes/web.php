<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuaranteeController;
use App\Http\Controllers\ProfileController;


//  Public Route


Route::get('/', function () {
    return view('welcome');
});


//  Common Authenticated User Routes (Both Admin and User)


Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


//  Admin-Only Routes


Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::resource('guarantees', GuaranteeController::class);
    Route::get('/guarantees/upload', [GuaranteeController::class, 'uploadForm'])->name('guarantees.upload.form');
    Route::post('/guarantees/upload', [GuaranteeController::class, 'handleUpload'])->name('guarantees.upload');
    Route::get('/uploads', [GuaranteeController::class, 'listUploads'])->name('guarantees.upload.list');
    Route::delete('/uploads/{id}', [GuaranteeController::class, 'deleteUpload'])->name('guarantees.upload.delete');
    Route::get('/uploads/{id}/download', [GuaranteeController::class, 'downloadUpload'])->name('guarantees.upload.download');

});


//  Breeze Auth (Login, Register, etc.)


require __DIR__.'/auth.php';
