<?php

use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DocumentationController as AdminDocumentationController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\User\UserProjectController;
use App\Http\Controllers\User\DocumentationController as UserDocumentationController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ─── Dashboard ────────────────────────────────────────────────────────────────
Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->role === 'admin') {

        $totalProjects  = \App\Models\Project::count();
        $totalDocs      = \App\Models\Documentation::count();
        $publishedDocs  = \App\Models\Documentation::where('status', 'published')->count();

        $totalUsers     = \App\Models\User::where('role', '!=', 'admin')->count();
        $activeUsers    = \App\Models\User::where('role', '!=', 'admin')
                            ->where('status', 'active')->count();

        $recentProjects = \App\Models\Project::with(['users', 'owner', 'timeLogs'])
                            ->latest()->take(5)->get();

        $recentUsers    = \App\Models\User::where('role', '!=', 'admin')
                            ->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalProjects', 'totalDocs', 'publishedDocs',
            'totalUsers', 'activeUsers', 'recentProjects', 'recentUsers'
        ));

    } else {

        $hour = now()->hour;

        $activeProjects = $user->projects()
            ->where('projects.status', 'active')
            ->with(['timeLogs' => fn($q) => $q->where('user_id', $user->id)])
            ->withCount(['documentations' => fn($q) => $q->where('created_by', $user->id)])
            ->latest()
            ->take(5)
            ->get();

        $allProjects = $user->projects()
            ->with(['timeLogs' => fn($q) => $q->where('user_id', $user->id)])
            ->withCount(['documentations' => fn($q) => $q->where('created_by', $user->id)])
            ->get();

        $recentDocs = $user->documentations()
            ->with('project')
            ->latest()
            ->take(5)
            ->get();

        $totalHours         = $user->timeLogs()->sum('hours_spent');
        $activeProjectCount = $user->projects()->where('projects.status', 'active')->count();
        $totalProjectCount  = $user->projects()->count();
        $totalDocs          = $user->documentations()->count();

        return view('dashboard.user', compact(
            'activeProjects', 'allProjects', 'recentDocs',
            'totalHours', 'activeProjectCount', 'totalProjectCount', 'totalDocs', 'hour'
        ));
    }

})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__ . '/auth.php';

// ─── Profile ──────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── User Routes ──────────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    Route::prefix('user')->name('user.')->middleware(['auth'])->group(function () {

        // Documentation — specific routes MUST come before resource-style {documentation} routes
        Route::post('documentations/upload-image',   [App\Http\Controllers\User\UserDocumentationController::class, 'uploadImage'])->name('documentations.uploadImage');
        Route::post('documentations/import-readme',  [App\Http\Controllers\User\UserDocumentationController::class, 'importReadme'])->name('documentations.importReadme');
        Route::get('documentations',                 [App\Http\Controllers\User\UserDocumentationController::class, 'index'])->name('documentations.index')->middleware('non-sales');
        Route::get('documentations/create',          [App\Http\Controllers\User\UserDocumentationController::class, 'create'])->name('documentations.create')->middleware('non-sales');
        Route::post('documentations',                [App\Http\Controllers\User\UserDocumentationController::class, 'store'])->name('documentations.store')->middleware('non-sales');
        Route::get('documentations/{documentation}',       [App\Http\Controllers\User\UserDocumentationController::class, 'show'])->name('documentations.show');
        Route::get('documentations/{documentation}/edit',  [App\Http\Controllers\User\UserDocumentationController::class, 'edit'])->name('documentations.edit')->middleware('non-sales');
        Route::put('documentations/{documentation}',       [App\Http\Controllers\User\UserDocumentationController::class, 'update'])->name('documentations.update')->middleware('non-sales');
        Route::delete('documentations/{documentation}',    [App\Http\Controllers\User\UserDocumentationController::class, 'destroy'])->name('documentations.destroy')->middleware('non-sales');

        // Projects
        Route::resource('projects', UserProjectController::class);
    });

    Route::resource('projects.documentations', DocumentationController::class);
    Route::post('projects/{project}/documentations/{documentation}/comments', [App\Http\Controllers\DocumentationController::class, 'storeComment'])->name('projects.documentations.comments.store');
    Route::post('/user/time-logs',             [App\Http\Controllers\User\TimeLogController::class, 'store'])->name('user.timeLogs.store');
    Route::delete('/user/time-logs/{timeLog}', [App\Http\Controllers\User\TimeLogController::class, 'destroy'])->name('user.timeLogs.destroy');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Import README — must be defined BEFORE the resource so it's not caught by {documentation}
    Route::post('documentations/import-readme', [AdminDocumentationController::class, 'importReadme'])->name('documentations.importReadme');

    Route::resource('projects',       AdminProjectController::class);
    Route::resource('documentations', AdminDocumentationController::class);

    // User management
    Route::get('users',                  [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('users/create',           [App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
    Route::post('users',                 [App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}',           [App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit',      [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}',           [App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::patch('users/{user}/status',  [App\Http\Controllers\Admin\UserController::class, 'updateStatus'])->name('users.updateStatus');
    Route::delete('users/{user}',        [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    Route::delete('projects/{project}/remove-user/{user}', [AdminProjectController::class, 'removeUser'])->name('projects.removeUser');
});

