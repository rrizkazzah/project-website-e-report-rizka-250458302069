<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DataUserController;

Route::get('/', function () {
    return view('welcome');
});
 

// Route biasa
Route::get('/santri',function(){
    return('helo halo hai');
});

// route parameter
Route::get('/halolo/{nama}',function($nama){
    return 'selamaaatt dataaangg ' . $nama;
});

// route name
Route::get('/buah',function(){
    return 'mangga, jeruk, apel';
})->name('fruit');

// contoh route dengan view
// jika file html nya ada di dalam folder maka panggil dulu nama foldernya
// contoh : namaFolder.namaFile
// tetapi jika file html nya langsung menyentuh folder view maka langsung saja panggil nama filenya
Route::get('/landing-page',function(){
    return view('Test.landingpage');
});

// route utk admin
Route::prefix('admin')->middleware(['auth','admin'])->group(function () {
    Route::get('/dashboardAdmin',function () {
        return view('admin.dashboardAdmin');
    });
    Route::controller(DataUserController::class)->group(function(){
        // ini route utk nampilin table data user
        Route::get('/data-user','index')->name('index.data-user');
        // ini route utk menampilakn form data user
        Route::get('/form-data-user','formDataUser')->name('form.dataUser');
        // ini utk proses create/tambah data user
        Route::post('/create-data-user','createDataUser')->name('create.dataUser');
        // ini route utk menampilkan form edit data
        Route::get('edit-data-user/{id}','editDataUser')->name('edit.dataUser');
        // ini route utk proses update data user
        Route::put('update-data-user/{id}','updateDataUser')->name('update-DataUser');
        Route::delete('delete-data-user/{id}','deleteDataUser')->name('delete-DataUser');
    });
});

// route utk user
Route::prefix('user')->middleware(['auth','user'])->group(function () {
    Route::get('/dashboardUser',function () {
        return view('user.dashboardUser');
    });
    
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
