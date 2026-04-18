<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ProfileController;
use App\Models\Pengaduan;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

// Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login-process');

// Dashboard Route (Protected)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $pengaduan = Pengaduan::orderBy('tanggal_lapor', 'desc')->get();
        } else {
            $pengaduan = Pengaduan::where('id_user', auth()->id())
                ->orderBy('tanggal_lapor', 'desc')
                ->get();
        }

        $totalPengaduan = $pengaduan->count();
        $pendingCount = $pengaduan->where('status', 'pending')->count();
        $diprosesCount = $pengaduan->where('status', 'diproses')->count();
        $selesaiCount = $pengaduan->where('status', 'selesai')->count();
        $adminView = $user->role === 'admin';
        $totalUsers = $adminView ? User::count() : 0;

        return view('dashboard', compact(
            'pengaduan',
            'totalPengaduan',
            'pendingCount',
            'diprosesCount',
            'selesaiCount',
            'adminView',
            'totalUsers'
        ));
    })->name('dashboard');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Pengaduan Routes
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{id}', [PengaduanController::class, 'show'])->name('pengaduan.show');
    Route::get('/pengaduan/{id}/edit', [PengaduanController::class, 'edit'])->name('pengaduan.edit');
    Route::put('/pengaduan/{id}', [PengaduanController::class, 'update'])->name('pengaduan.update');
    Route::delete('/pengaduan/{id}', [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
