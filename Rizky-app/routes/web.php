<?php

use App\Http\Controllers\datacartController;
use App\Http\Controllers\DatacartController as ControllersDatacartController;
use App\Http\Controllers\LeafletController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\LoginFormController;
use App\Http\Controllers\MediaCetak;
use App\Http\Controllers\MediaCetakController;
use App\Http\Controllers\PosterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\usersController;
use App\Livewire\Forms\LoginForm;
use Illuminate\Routing\RouteUri;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Route as RoutingRoute;
use App\Mail\MyEmail;
use Illuminate\Routing\RouteGroup;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/welcome', function(){
    return view('welcome');
});

Route::get('/', function () {
    return view('auth.login');
});

// Interface Pengguna
Route::get('/dashboard', [MediaCetakController::class, 'dash'])->middleware(['auth', 'verified'])->name('Dashboard');

// Pilih Poster
Route::get('/poster', [MediaCetakController::class, 'poster'])->name('Poster');

Route::get('/poster/{id}', [MediaCetakController::class, 'PesanPoster'])->name('Poster.pesan');
Route::post('/poster/{id}', [MediaCetakController::class, 'TambahPoster'])->name('Poster.pesan');

// Pilih Leaflet
Route::get('/leaflet', [MediaCetakController::class, 'leaflet'])->name('Leaflet');

Route::get('/leaflet/{id}', [MediaCetakController::class, 'PesanLeaflet'])->name('Leaflet.pesan');
Route::post('/leaflet/{id}', [MediaCetakController::class, 'TambahLeaflet'])->name('Leaflet.pesan');

// Data Pengguna
Route::middleware('auth')->group(function(){
    Route::get('/users', [usersController::class, 'user'])->name('Pengguna');

    Route::get('/createusers/tambah', [usersController::class, 'create'])->name('create.users');
    Route::post('/createusers/tambah', [usersController::class, 'tambah'])->name('create.users');
    
    Route::get('/edituser/{id}', [usersController::class, 'edituser'])->name('editusers');
    Route::put('/edituser/{id}', [usersController::class, 'updateuser'])->name('update');

    Route::delete('edituser/{id}', [usersController::class, 'deleteuser'])->name('deleteuser');
});

// Data Poster
Route::get('/data-poster', [PosterController::class, 'poster'])->name('DataPoster');

Route::get('/data-poster/tambah', [PosterController::class, 'create'])->name('poster.create');
Route::post('/data-poster/tambah', [PosterController::class, 'tambah'])->name('poster.create');

Route::get('/edit-poster/{id}', [PosterController::class, 'edit'])->name('poster.edit');
Route::put('/edit-poster/{id}', [PosterController::class, 'ubah'])->name('poster.ubah');

Route::delete('edit-poster/{id}', [PosterController::class, 'hapus'])->name('poster.delete');

// Data Leaflet
Route::get('/data-leaflet', [LeafletController::class, 'leaflet'])->name('DataLeaflet');

Route::get('/data-leaflet/tambah', [LeafletController::class, 'create'])->name('leaflet.create');
Route::post('/data-leaflet/tambah', [LeafletController::class, 'tambah'])->name('leaflet.create');

Route::get('/edit-leaflet/{id}', [LeafletController::class, 'edit'])->name('leaflet.edit');
Route::put('/edit-leaflet/{id}', [LeafletController::class, 'ubah'])->name('leaflet.ubah');

Route::delete('/edit-leaflet/{id}', [LeafletController::class, 'hapus'])->name('leaflet.delete');

// Data Pesanan
Route::get('/data-cart', [DatacartController::class, 'datacart'])->name('Data Pesanan');

Route::get('/edit-cart/{id}', [DatacartController::class, 'EditPesanan'])->name('Pesan.edit');
Route::put('/edit-cart/{id}', [DatacartController::class, 'UbahPesanan'])->name('Pesan.ubah');

Route::delete('/edit-cart/{id}', [DatacartController::class, 'HapusPesanan'])->name('Pesan.delete');

// Profile User
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::prefix('lecturer')
//     ->name('lecturer.')
//     ->group(function() {
//         Route::get('/', [LecturerController::class, 'index'])->name('index');
// });

// Route::get('/coba', function () {
//     return view('CobaChild');
// });

Route::get('/loginform', [LoginFormController::class, 'login']);
Route::post('/loginform', [LoginFormController::class, 'authenticate']);

Route::get('/mediacetak', [MediaCetakController::class, 'dashboard']);

require __DIR__.'/auth.php';

Route::get('/testroute', function(){
    $name = "Mailtrap";
    Mail::to('rcf2512@gmail.com')->send(new MyEmail($name));
});