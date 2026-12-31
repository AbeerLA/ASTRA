<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\TourismDestinationController;
use App\Http\Controllers\Admin\TourismPackageController;
use App\Http\Controllers\Admin\PillarController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\SettingController;

use App\Models\TourismDestination;
use App\Models\HeroSlide;
use App\Models\Facility;
use App\Models\Pillar;
use App\Models\News;
use App\Models\Faq;
use App\Models\AboutSection;
/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {

    $slides = HeroSlide::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        
// Homepage: Show only 4 active facilities with media gallery.
$facilities = Facility::with('media')
    ->orderByDesc('created_at')
    ->orderByDesc('id')
    ->get();

$destinations = TourismDestination::with('media')
    ->orderBy('sort_order')
    ->get();

$pillars = Pillar::with('media')
    ->where('is_active', true)
    ->orderBy('sort_order')
    ->get();

    $newsItems = News::with('media')
    ->where('status', 'published')
        ->where(function ($query) {
            $query->whereNull('published_at')
                ->orWhere('published_at', '<=', now());
        })
        ->orderByDesc('published_at')
        ->take(3)
        ->get();

    $faqs = Faq::where('is_active', true)
        ->orderBy('sort_order')
        ->get();


        // Get About Section
$aboutSection = AboutSection::first();

return view('pages.home', compact(
    'slides',
    'facilities',
    'destinations',
    'pillars',
    'newsItems',
    'aboutSection',
    'faqs'
));

})->name('home');


// Old Home URL
Route::redirect('/home', '/')
    ->name('home.index');


// Wisata Page
// Wisata Page: Show ALL tourism destinations.
Route::get('/wisata', function () {

    $destinations = TourismDestination::with('media')
        ->orderBy('sort_order')
        ->get();

    return view('pages.wisata', compact('destinations'));

})->name('wisata.index');

// Profil Desa
Route::redirect('/profil-desa', '/#tentang-desa')
    ->name('village-profile');


// Program
Route::redirect('/program-desa', '/#program-desa')
    ->name('village-tourism');


// Wisata from Header
Route::redirect('/wisata-kampung', '/wisata')
    ->name('village-programs');


// Berita
Route::get('/berita', function () {

    $newsItems = News::with('media')
        ->where('status', 'published')
        ->where(function ($query) {
            $query->whereNull('published_at')
                ->orWhere('published_at', '<=', now());
        })
        // Put articles with publication dates first.
        ->orderByRaw('published_at IS NULL ASC')
        // Newest articles first.
        ->orderByDesc('published_at')
        // Use ID to keep the ordering consistent.
        ->orderByDesc('id')
        // Display 6 articles per page.
        ->paginate(6);

    return view('pages.berita', compact('newsItems'));

})->name('news.index');

// Kontak
Route::redirect('/kontak', '/#footer')
    ->name('contact');

// Facilities Page: Show ALL facilities.
Route::get('/fasilitas', function () {

    $facilities = Facility::with('media')
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->get();

    return view('pages.fasilitas', compact('facilities'));

})->name('facilities');


// Individual Facility Detail Page (SEO-friendly URLs).
Route::get('/fasilitas/{identifier}', function (string $identifier) {

    // Redirect old numeric URLs to the new slug URL.
    if (ctype_digit($identifier)) {
        $facility = Facility::findOrFail($identifier);

        return redirect()->route('facilities.show', [
            'identifier' => $facility->slug,
        ], 301);
    }

    // Find facility using its slug.
    $facility = Facility::where('slug', $identifier)->firstOrFail();

    // Load media for the selected facility.
    $facility->load('media');

    // Get all other facilities for the sidebar.
    $otherFacilities = Facility::with('media')
        ->where('id', '!=', $facility->id)
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->get();

    return view('pages.fasilitas-detail', compact(
        'facility',
        'otherFacilities'
    ));

})->name('facilities.show');
    
    /*
|--------------------------------------------------------------------------
| ADMIN AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');

});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        Route::get('/', [HeroSlideController::class, 'index'])
            ->name('dashboard');
            
        Route::patch('hero-slides/{heroSlide}/toggle-status', [HeroSlideController::class, 'toggleStatus'])
            ->name('hero-slides.toggle-status');

        Route::resource('hero-slides', HeroSlideController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('facilities', FacilityController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('tourism-destinations', TourismDestinationController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('tourism-packages', TourismPackageController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('pillars', PillarController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('news', NewsController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('faqs', FaqController::class)
            ->except(['create', 'show', 'edit']);

        // ABOUT SECTION
        Route::post('/about-section', [AboutSectionController::class, 'update'])
            ->name('about-section.update');

        // SETTINGS
        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::post('/settings', [SettingController::class, 'update'])
            ->name('settings.update');

    });