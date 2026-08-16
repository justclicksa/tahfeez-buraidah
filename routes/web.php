<?php

use App\Http\Controllers\Admin\AlbumPhotoController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\JobFormBuilderController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SurveyAdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| الواجهة العامة (الموقع)
|--------------------------------------------------------------------------
*/
Route::controller(PublicController::class)->middleware('track.visit')->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/organize', 'organize')->name('organize');
    Route::get('/transparency', 'transparency')->name('transparency');
    Route::get('/departments', 'departments')->name('departments');
    Route::get('/imams', 'imams')->name('imams');
    Route::get('/services', 'services')->name('services');

    Route::get('/news', 'newsIndex')->name('news.index');
    Route::get('/news/{slug}', 'newsShow')->name('news.show');

    Route::get('/awards', 'awards')->name('awards');
    Route::get('/stats', 'stats')->name('stats');
    Route::get('/media-center', 'mediaCenter')->name('media.center');
    Route::get('/videos', 'videos')->name('videos');
    Route::get('/videos/{id}', 'videoShow')->whereNumber('id')->name('videos.show');

    Route::get('/photos', 'photos')->name('photos');
    Route::get('/photos/{id}', 'photoAlbum')->whereNumber('id')->name('photos.album');

    Route::get('/jobs', 'jobs')->name('jobs');
    Route::get('/jobs/apply/{vacancy?}', 'jobApply')->name('jobs.apply');
    Route::post('/jobs/apply', 'jobStore')->name('jobs.apply.store');
    Route::get('/jobs/{id}', 'jobShow')->whereNumber('id')->name('jobs.show');

    Route::get('/volunteer', 'volunteer')->name('volunteer');
    Route::get('/volunteer/apply/{opportunity?}', 'volunteerApply')->name('volunteer.apply');
    Route::post('/volunteer/apply', 'volunteerStore')->name('volunteer.apply.store');

    Route::get('/visit-request', 'visitRequest')->name('visit-request');
    Route::post('/visit-request', 'visitStore')->name('visit-request.store');

    Route::get('/complaints', 'complaints')->name('complaints');
    Route::post('/complaints', 'complaintStore')->name('complaints.store');

    Route::get('/donate/accounts', 'donateAccounts')->name('donate.accounts');
    Route::get('/donate/shops', 'donateShops')->name('donate.shops');

    Route::get('/p/{slug}', 'page')->name('page.show');
});

/*
|--------------------------------------------------------------------------
| استمارة المسح الأمني (عامة) — منقولة من نظام tahfeedh-survey
|--------------------------------------------------------------------------
*/
Route::middleware('track.visit')->group(function () {
    Route::get('/survey', [SurveyController::class, 'show'])->name('survey.show');
    Route::post('/survey/submit', [SurveyController::class, 'store'])->name('survey.store');
});

Route::get('/storage/{path}', function (string $path) {
    $base = realpath(storage_path('app/public'));
    $file = realpath(storage_path('app/public/' . ltrim($path, '/')));

    abort_if(! $base || ! $file || ! str_starts_with($file, $base . DIRECTORY_SEPARATOR), 404);

    return response()->file($file);
})->where('path', '.*')->name('public.storage');

/*
|--------------------------------------------------------------------------
| لوحة التحكم
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin.access'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

    Route::resource('users', UserController::class)->except('show')->middleware('admin.only');

    // مدير القوائم ومنشئ الصفحات (قبل المحرك العام لتفادي التقاط {resource})
    Route::resource('menu', MenuController::class)->except('show');
    Route::resource('pages', PageController::class)->except('show');

    // إدارة نماذج «المسح الأمني» (قبل المحرك العام لتفادي التقاط {resource})
    Route::get('surveys', [SurveyAdminController::class, 'index'])->name('surveys.index');
    Route::get('surveys/api', [SurveyAdminController::class, 'apiIndex'])->name('surveys.api.index');
    Route::post('surveys/api/{surveySubmission}', [SurveyAdminController::class, 'apiUpdate']);
    Route::put('surveys/api/{surveySubmission}', [SurveyAdminController::class, 'apiUpdate'])->name('surveys.api.update');
    Route::delete('surveys/api/{surveySubmission}', [SurveyAdminController::class, 'destroy'])->name('surveys.api.destroy');
    Route::get('surveys/settings', [SurveyAdminController::class, 'settingsIndex'])->name('surveys.settings.index');
    Route::post('surveys/settings', [SurveyAdminController::class, 'settingsUpdate']);
    Route::put('surveys/settings', [SurveyAdminController::class, 'settingsUpdate'])->name('surveys.settings.update');

    // نظام التوظيف: مصمم النموذج + إدارة الطلبات (قبل المحرك العام لتفادي التقاط {resource})
    Route::get('job-form', [JobFormBuilderController::class, 'index'])->name('job-form.index');
    Route::post('job-form', [JobFormBuilderController::class, 'save'])->name('job-form.save');
    Route::get('job-applications', [JobApplicationController::class, 'index'])->name('job-applications.index');
    Route::get('job-applications/export', [JobApplicationController::class, 'export'])->name('job-applications.export');
    Route::get('job-applications/{application}', [JobApplicationController::class, 'show'])->name('job-applications.show');
    Route::put('job-applications/{application}', [JobApplicationController::class, 'update'])->name('job-applications.update');
    Route::delete('job-applications/{application}', [JobApplicationController::class, 'destroy'])->name('job-applications.destroy');

    // صور مواضيع مركز الصور (قبل المحرك العام لتفادي التقاط {resource})
    Route::get('photo-albums/{album}/photos', [AlbumPhotoController::class, 'index'])->name('album-photos.index');
    Route::post('photo-albums/{album}/photos', [AlbumPhotoController::class, 'store'])->name('album-photos.store');
    Route::post('photo-albums/{album}/refresh', [AlbumPhotoController::class, 'refresh'])->name('album-photos.refresh');
    Route::put('photo-albums/{album}/photos/{photo}', [AlbumPhotoController::class, 'update'])->name('album-photos.update');
    Route::delete('photo-albums/{album}/photos/{photo}', [AlbumPhotoController::class, 'destroy'])->name('album-photos.destroy');

    // محرك الوحدات العام (CRUD لكل وحدات المحتوى)
    Route::get('{resource}', [ResourceController::class, 'index'])->name('resource.index');
    Route::get('{resource}/create', [ResourceController::class, 'create'])->name('resource.create');
    Route::post('{resource}', [ResourceController::class, 'store'])->name('resource.store');
    Route::get('{resource}/{id}/edit', [ResourceController::class, 'edit'])->name('resource.edit');
    Route::put('{resource}/{id}', [ResourceController::class, 'update'])->name('resource.update');
    Route::delete('{resource}/{id}', [ResourceController::class, 'destroy'])->name('resource.destroy');
});

// توجيه /dashboard (افتراضي Breeze) إلى لوحة التحكم
Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
