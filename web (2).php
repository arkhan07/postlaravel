<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WpController;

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

// Route::get('/laravel', function () {
//     return view('welcome');
// });

// Route::view('/', 'home', ['name' => 'this is PaYou website project']);

// Route::redirect('/', '/laravel');
Route::name('beranda')->group(function () {
    Route::get('/', function () {
        return view('beranda', [
            "title" => "PaYou | Solusi Manajemen Pembukaan Usaha"
        ]);
    });
});

Route::prefix('pembukuan')->name('pembukuan')->group(function () {
    Route::get('/', function () {
        return view('pembukuan', [
            "title" => "Aplikasi Pembukuan Keuangan | PaYou"
        ]);
    });
});

Route::prefix('rental')->name('rental')->group(function () {
    Route::get('/', function () {
        return view('rental', [
            "title" => "Aplikasi Rental Mobil, Elektronik & Alat Berat | PaYou"
        ]);
    });
});

Route::prefix('service')->name('service')->group(function () {
    Route::get('/', function () {
        return view('service', [
            "title" => "Aplikasi Service HP & Komputer | PaYou"
        ]);
    });
});

Route::prefix('accounting')->name('accounting')->group(function () {
    Route::get('/', function () {
        return view('accounting', [
            "title" => "Aplikasi Akuntansi Usaha | PaYou"
        ]);
    });
});

Route::prefix('inventory')->name('inventory')->group(function () {
    Route::get('/', function () {
        return view('inventory', [
            "title" => "Inventory | PaYou"
        ]);
    });
});

Route::prefix('fitur')->name('fitur')->group(function () {
    Route::get('/', function () {
        return view('fitur', [
            "title" => "Fitur Lengkap Sesuai Kebutuhan | PaYou"
        ]);
    });
});

Route::prefix('harga')->name('harga')->group(function () {
    Route::get('/', function () {
        return view('harga', [
            "title" => "Harga Aplikasi | PaYou"
        ]);
    });
});

Route::prefix('kontak')->name('kontak')->group(function () {
    Route::get('/', function () {
        return view('kontak', [
            "title" => "Kontak | PaYou"
        ]);
    });
});

Route::prefix('term')->name('term')->group(function () {
    Route::get('/', function () {
        return view('term', [
            "title" => "Term of Use | PaYou"
        ]);
    });
});

Route::prefix('mitra')->name('mitra')->group(function () {
    Route::get('/', function () {
        return view('mitra', [
            "title" => "Join Mitra | PaYou"
        ]);
    });
});

Route::prefix('afiliate')->name('afiliate')->group(function () {
    Route::get('/', function () {
        return view('afiliate', [
            "title" => "Afiliate | PaYou"
        ]);
    });
});

Route::prefix('repair')->name('repair')->group(function () {
    Route::get('/', function () {
        return view('repair', [
            "title" => "Bisnis Repair | PaYou"
        ]);
    });
});

Route::prefix('solusi-rental')->name('solusi-rental')->group(function () {
    Route::get('/', function () {
        return view('solusi-rental', [
            "title" => "Solusi Rental | PaYou"
        ]);
    });
});

Route::prefix('form-demo')->name('form-demo')->group(function () {
    Route::get('/', function () {
        return view('form-demo', [
            "title" => "Form Pengajuan Demo | PaYou"
        ]);
    });
});

Route::prefix('form-register')->name('form-register')->group(function () {
    Route::get('/', function () {
        return view('form-register', [
            "title" => "Form Pengajuan Pesanan | PaYou"
        ]);
    });
});

Route::prefix('form-umkm')->name('form-umkm')->group(function () {
    Route::get('/', function () {
        return view('form-umkm', [
            "title" => "Form Pengajuan UMKM | PaYou"
        ]);
    });
});

Route::prefix('form-afiliate')->name('form-afiliate')->group(function () {
    Route::get('/', function () {
        return view('form-afiliate', [
            "title" => "Form Pengajuan Afiliate | PaYou"
        ]);
    });
});

Route::prefix('form-meeting')->name('form-meeting')->group(function () {
    Route::get('/', function () {
        return view('form-meeting', [
            "title" => "Form Pengajuan Afiliate | PaYou"
        ]);
    });
});

// Wp //
Route::prefix('artikel')->name('artikel')->group(function () {
    Route::get('/', [WpController::class, 'index']);
    Route::get('{postName}',[WpController::class, 'show'])->name('.show') ;
});
