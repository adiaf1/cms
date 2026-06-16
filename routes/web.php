<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PersonalBrandController;
use App\Models\PersonalBrandProfile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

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

Route::get('/', function () {
    $profile = null;

    if (Schema::hasTable('personal_brand_profiles')) {
        $profile = PersonalBrandProfile::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->with([
                'stats',
                'services',
                'projects',
                'processSteps',
                'testimonials',
                'socialLinks',
            ])
            ->first();
    }

    return view('welcome', compact('profile'));
});


// Dashboard umum berdasarkan role
Route::middleware('auth')->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Profil (semua user yang login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route hanya untuk Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
});

// Route untuk Admin dan Editor
Route::middleware(['auth', 'role:admin|editor'])->group(function () {
   Route::get('/personal-brand', [PersonalBrandController::class, 'index'])->name('personal-brand.index');
   Route::put('/personal-brand/profile', [PersonalBrandController::class, 'updateProfile'])->name('personal-brand.profile.update');
   Route::post('/personal-brand/stats', [PersonalBrandController::class, 'storeStat'])->name('personal-brand.stats.store');
   Route::put('/personal-brand/stats/{stat}', [PersonalBrandController::class, 'updateStat'])->name('personal-brand.stats.update');
   Route::delete('/personal-brand/stats/{stat}', [PersonalBrandController::class, 'destroyStat'])->name('personal-brand.stats.destroy');
   Route::post('/personal-brand/services', [PersonalBrandController::class, 'storeService'])->name('personal-brand.services.store');
   Route::put('/personal-brand/services/{service}', [PersonalBrandController::class, 'updateService'])->name('personal-brand.services.update');
   Route::delete('/personal-brand/services/{service}', [PersonalBrandController::class, 'destroyService'])->name('personal-brand.services.destroy');
   Route::post('/personal-brand/projects', [PersonalBrandController::class, 'storeProject'])->name('personal-brand.projects.store');
   Route::put('/personal-brand/projects/{project}', [PersonalBrandController::class, 'updateProject'])->name('personal-brand.projects.update');
   Route::delete('/personal-brand/projects/{project}', [PersonalBrandController::class, 'destroyProject'])->name('personal-brand.projects.destroy');
   Route::post('/personal-brand/process-steps', [PersonalBrandController::class, 'storeProcessStep'])->name('personal-brand.process-steps.store');
   Route::put('/personal-brand/process-steps/{processStep}', [PersonalBrandController::class, 'updateProcessStep'])->name('personal-brand.process-steps.update');
   Route::delete('/personal-brand/process-steps/{processStep}', [PersonalBrandController::class, 'destroyProcessStep'])->name('personal-brand.process-steps.destroy');
   Route::post('/personal-brand/testimonials', [PersonalBrandController::class, 'storeTestimonial'])->name('personal-brand.testimonials.store');
   Route::put('/personal-brand/testimonials/{testimonial}', [PersonalBrandController::class, 'updateTestimonial'])->name('personal-brand.testimonials.update');
   Route::delete('/personal-brand/testimonials/{testimonial}', [PersonalBrandController::class, 'destroyTestimonial'])->name('personal-brand.testimonials.destroy');
   Route::post('/personal-brand/social-links', [PersonalBrandController::class, 'storeSocialLink'])->name('personal-brand.social-links.store');
   Route::put('/personal-brand/social-links/{socialLink}', [PersonalBrandController::class, 'updateSocialLink'])->name('personal-brand.social-links.update');
   Route::delete('/personal-brand/social-links/{socialLink}', [PersonalBrandController::class, 'destroySocialLink'])->name('personal-brand.social-links.destroy');

});

require __DIR__.'/auth.php';
