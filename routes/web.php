<?php

use App\Http\Controllers\{
    DashboardController, StudentController, SubjectController,
    ScoreController, ReportController, UserController, ProfileController,
    SubjectAspectController, SubjectItemAspectController
};
use Illuminate\Support\Facades\Route;
use Illuminate\Auth\Middleware\Authorize;

use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['auth', 'role:admin|guru'])->group(function() {
        Route::resource('subject-aspects', SubjectAspectController::class);
    });

    Route::group(['middleware' => ['role:admin']], function () {
        Route::get('/tes-role', function() {
            return 'Middleware role OK!';
        })->name('tes-role');
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('students', StudentController::class);
        Route::resource('subjects', SubjectController::class);
        Route::resource('users', UserController::class);
    });

    Route::middleware(['role:admin|guru'])->group(function () {
        Route::get('/scores/input', [ScoreController::class, 'index'])->name('scores.input');
        Route::post('/scores/store', [ScoreController::class, 'store'])->name('scores.store');

        // 🔹 route AJAX untuk ambil aspek berdasarkan pelajaran
        Route::get('/subjects/{id}/aspects', [SubjectAspectController::class, 'getBySubject']);
        Route::post('/scores/update-inline', [ScoreController::class, 'updateInline'])->name('scores.updateInline');

    });

    Route::middleware(['role:admin|guru|ortu', 'ortu.access'])->group(function () {
        Route::get('/reports/{student}', [ReportController::class, 'show'])->name('reports.show');
        Route::get('/reports/{student}/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    });

    Route::get('/students/{id}/rekap', [StudentController::class, 'rekap'])
        ->name('students.rekap')
        ->middleware('role:admin|guru');

    Route::post('/subjects/{id}/items', [SubjectController::class, 'storeItem']);
    Route::delete('/subjects/items/{id}/delete', [SubjectController::class, 'destroyItem']);

    Route::middleware(['auth', 'role:admin'])->group(function() {
        Route::resource('users', UserController::class);
    });

    Route::middleware(['auth', 'role:admin|guru'])->group(function () {
        Route::resource('subject-item-aspects', SubjectItemAspectController::class);
    });

    // ambil items by subject (existing) — jika belum ada
    Route::get('/subjects/{id}/items', [SubjectController::class, 'getItems']);

    // ambil aspects by item (baru)
    Route::get('/subject-items/{id}/aspects', [SubjectItemAspectController::class, 'getByItem']);

    // scores
    Route::post('/scores/store', [ScoreController::class, 'store'])->name('scores.store');
    Route::post('/scores/update-inline', [ScoreController::class, 'updateInline'])->name('scores.updateInline');
});


require __DIR__.'/auth.php';
