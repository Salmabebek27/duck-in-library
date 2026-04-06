<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; 
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\FeedbackController; // Import Controller Baru
use App\Models\Notification;

// --- GUEST ROUTES ---
Route::get('/', function () { return view('home'); })->name('home');
Route::get('/home', function () { return view('home'); });

// --- AUTHENTICATED ROUTES ---
Route::middleware('auth')->group(function () {

    // 1. Dashboard Redirect (Admin vs User)
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'admin') return view('dashboard'); 
        return redirect()->route('user.katalog');
    })->name('dashboard');

    // 2. Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/password-update', [ProfileController::class, 'updatePassword'])->name('password.update');

    // 3. Buku & Katalog
    Route::resource('bukus', BukuController::class);
    Route::get('/katalog', [BukuController::class, 'index'])->name('user.katalog');
    Route::get('/katalog/{buku}', [BukuController::class, 'show'])->name('bukus.show');
    
    // Search Universal (Admin & User)
    Route::get('/admin/search-universal', [BukuController::class, 'searchUniversal'])->name('admin.search');
    Route::get('/user/search-buku', [BukuController::class, 'searchUser'])->name('user.search');

    // 4. Kelola Anggota
    Route::get('/anggotas/{user_id}/histori', [AnggotaController::class, 'getHistori'])->name('anggotas.histori');
    Route::get('/anggotas-search', [AnggotaController::class, 'index'])->name('anggotas.search');
    Route::resource('anggotas', AnggotaController::class);

    // 5. Sirkulasi / Peminjaman
    Route::resource('pinjams', PinjamController::class);
    Route::patch('/pinjams/{pinjam}/approve', [PinjamController::class, 'approve'])->name('pinjams.approve');
    Route::patch('/pinjams/{pinjam}/kembalikan', [PinjamController::class, 'kembalikan'])->name('pinjams.kembalikan');
    Route::get('/histori-peminjaman', [PinjamController::class, 'index'])->name('pinjams.histori');
    

    // 6. Notifikasi
    Route::post('/notifications/{id}/read', function($id) {
        $notif = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notif->update(['is_read' => true]);
        return response()->json(['success' => true]);
    });

    // 7. Kritik & Saran (User side)
    // Cari bagian feedback, ubah jadi gini:
    Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    // 8. Help
    Route::get('/help', function () {
        return view('help');
    })->name('help');

});

// --- ADMIN ONLY ROUTES (Feedback Management) ---
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/admin/masukan', [FeedbackController::class, 'index'])->name('admin.feedback');
    Route::delete('/admin/masukan/{feedback}', [FeedbackController::class, 'destroy'])->name('admin.feedback.destroy');
});

require __DIR__.'/auth.php';