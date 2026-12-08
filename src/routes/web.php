<?php

use App\Http\Controllers\LetterFileController;
use App\Livewire\Admin\AgencyManager;
use App\Livewire\Admin\ArchiveIndex;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\LetterTypeManager;
use App\Livewire\Admin\UserManager;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Instansi\Dashboard as InstansiDashboard;
use App\Livewire\Mahasiswa\CreateLetterRequest;
use App\Livewire\Mahasiswa\Dashboard as MahasiswaDashboard;
use App\Livewire\Mahasiswa\EditLetterRequest;
use App\Livewire\Shared\LetterDetail;
use App\Models\LetterType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', [
        'letterTypes' => LetterType::active()->orderBy('id')->get(),
    ]);
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function (Request $request) {
        return redirect()->route($request->user()->dashboardRoute());
    })->name('dashboard');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    })->name('logout');

    Route::get('/surat/{letterRequest}', LetterDetail::class)->name('letters.show');
    Route::get('/surat/{letterRequest}/lampiran/{attachment}', [LetterFileController::class, 'downloadAttachment'])
        ->name('letters.attachments.download');
    Route::get('/surat/{letterRequest}/dokumen/{type}', [LetterFileController::class, 'downloadDocument'])
        ->whereIn('type', ['issued', 'response'])
        ->name('letters.documents.download');
    Route::get('/surat/{letterRequest}/dokumen/{type}/preview', [LetterFileController::class, 'previewDocument'])
        ->whereIn('type', ['issued', 'response'])
        ->name('letters.documents.preview');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
            Route::get('/pengguna', UserManager::class)->name('users');
            Route::get('/instansi', AgencyManager::class)->name('agencies');
            Route::get('/jenis-surat', LetterTypeManager::class)->name('letter-types');
            Route::get('/arsip', ArchiveIndex::class)->name('archives');
        });

    Route::prefix('mahasiswa')
        ->name('mahasiswa.')
        ->middleware('role:mahasiswa')
        ->group(function () {
            Route::get('/dashboard', MahasiswaDashboard::class)->name('dashboard');
            Route::get('/pengajuan/baru', CreateLetterRequest::class)->name('requests.create');
            Route::get('/pengajuan/{letterRequest}/revisi', EditLetterRequest::class)->name('requests.edit');
        });

    Route::prefix('instansi')
        ->name('instansi.')
        ->middleware('role:instansi')
        ->group(function () {
            Route::get('/dashboard', InstansiDashboard::class)->name('dashboard');
        });
});
