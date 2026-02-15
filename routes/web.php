<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EstateController;
use App\Http\Controllers\HomeController;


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

require __DIR__.'/auth.php';

//middle ware for the admin

Route::middleware(['auth', 'role:admin'])->group(function (){

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::resource('/admin/users', AdminControllers::class);

});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/crop/create', [PostController::class, 'crop.create']);
    Route::get('/crop/edit', [PostController::class, 'crop.edit']);


});

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard',[HomeController::class, 'index'])->name('index');

    //estate Routes
    Route::get('/estates', [EstateController::class, 'index'])->name('estates.index');
    Route::get('/estates/create', [EstateController::class, 'create'])->name('estates.create');
    Route::post('/estates', [EstateController::class, 'store'])->name('estates.store');
    Route::get('/estates/{estate}/edit', [EstateController::class, 'edit'])->name('estates.edit');
    Route::put('/estates/{estate}/update', [EstateController::class, 'update'])->name('estates.update');
    Route::delete('/estates/{estate}/delete', [EstateController::class, 'delete'])->name('estates.delete');



 

});



//Estates Routes

//Route::get('/estates/index', [EstateController::class, 'index'])->name('estates.index');


//Admin routes
//Route::get('/admin/dashboard',[HomeController::class, 'index'])->middleware('auth','admin');


