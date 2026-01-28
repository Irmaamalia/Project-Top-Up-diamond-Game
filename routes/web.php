<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\DiamondPackageController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\PaymentController;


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

/*Route::get('/', function () {
    return view('user.login');
});
*/
Route::get('/', [UserController::class, 'index']);

Route::middleware(['guest'])->group(function(){
    Route::get('/login',[SesiController::class, 'index'])->name('login');
    Route::post('/login',[SesiController::class, 'login']);
});
Route::get('/home',function(){
    return redirect('/halaman_admin');
});

Route::middleware(['auth'])->group(function(){
    Route::get('/halaman_admin',[AdminController::class, 'index'])->middleware('userAkses:admin');
    Route::get('/halaman_operator',[AdminController::class, 'operator'])->middleware('userAkses:operator');
    Route::get('/admin_operator', [AdminController::class, 'admin_tampil_operator']);
    Route::get('/tambah_operator', [AdminController::class, 'tambah_operator'])->name('tambah_operator');
    Route::post('/tambah_operator', [AdminController::class, 'proses_operator'])->name('tambah_operator');
    Route::get('/edit/{id}/operator',[AdminController::class, 'edit_operator']);
    Route::post('/edit/{id}/operator', [AdminController::class, 'update_operator']);
    Route::get('/hapus/{id}/operator', [AdminController::class, 'hapus_operator']);

    Route::get('/packet_diamond', [DiamondPackageController::class, 'index']);
    Route::get('/tambah_paket', [DiamondPackageController::class, 'tambah_paket_dm']);
    Route::post('/tambah_paket', [DiamondPackageController::class, 'proses_paket']);
    Route::get('/edit/{id}/paket_dm', [DiamondPackageController::class, 'edit_paket']);
    Route::post('/edit/{id}/paket_dm', [DiamondPackageController::class, 'update_paket']);
    Route::get('/hapus/{id}/paket_dm', [DiamondPackageController::class, 'delete_paket']);

   Route::get('/pesanan', [OrdersController::class, 'index']);
   Route::get('/hapus/{id}/pesanan', [OrdersController::class, 'hapus_pesanan'])->name('hapus_pesanan');
   Route::get('/edit/{id}/pesanan', [OrdersController::class, 'edit_pesanan']);
   Route::post('/edit/{id}/pesanan', [OrdersController::class, 'update_pesanan']);
   
   
    
    Route::get('/logout', [SesiController::class, 'logout']);
});

Route::get('/pesan', [OrdersController::class, 'pesanan']);

Route::post('/pesan', [OrdersController::class, 'checkout']);

Route::get('/detail_pesanan/{id}', [OrdersController::class, 'show'])->name('detail_pesanan');
Route::post('/midtrans-callback', [OrdersController::class, 'callback'])->name('midtrans.callback');







