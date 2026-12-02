
<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\RideFacilities\Index as RideFacilityIndex;
use App\Livewire\Admin\RideFacilities\Form as RideFacilityForm;
use App\Livewire\Admin\Services\Index as ServiceIndex;
use App\Livewire\Admin\Services\Form as ServiceForm;
use App\Livewire\Admin\SupportFacilities\Index as SupportFacilityIndex;
use App\Livewire\Admin\SupportFacilities\Form as SupportFacilityForm;
use App\Models\RideFacility;
use App\Models\Service;
use App\Models\SupportFacility;

Route::get('/', function () {
    $ridefacility = RideFacility::query()
        ->with('galleries')
        ->orderByDesc('id')
        ->get();
    $services = Service::query()
        ->with('galleries')
        ->orderByDesc('id')
        ->limit(2)
        ->get();
    $supportfacilities = SupportFacility::query()
        ->orderByDesc('id')
        ->get();

    return view('home', compact('ridefacility', 'services', 'supportfacilities'));
})->name('home');

Route::get('/our-rides', function(){
    $rides = RideFacility::query()
        ->with('galleries')
        ->orderByDesc('id')
        ->get();

    return view('our-rides', compact('rides'));
})->name('our-rides');

Route::get('/service', function(){
    $services = Service::query()
        ->with('galleries')
        ->orderByDesc('id')
        ->limit(2)
        ->get();
    
    $support = SupportFacility::query()
        ->orderByDesc('id')
        ->get();

    return view('service', compact('services', 'support'));
})->name('service');

Route::get('/services/{service:slug}', function (Service $service) {
    $otherServices = Service::where('id', '!=',$service->id)
        ->latest()
        ->take(2)
        ->get();

    return view('service-detail', compact('service', 'otherServices'));
})->name('services.show');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::view('/', 'admin.dashboard')
            ->name('dashboard');

        Route::get('/ride-facilities', RideFacilityIndex::class)
            ->name('ride-facilities.index');

        Route::get('/ride-facilities/create', RideFacilityForm::class)
            ->name('ride-facilities.create');

        Route::get('/ride-facilities/{rideFacility}/edit', RideFacilityForm::class)
            ->name('ride-facilities.edit');

        Route::get('/services', ServiceIndex::class)
            ->name('services.index');

        Route::get('/services/create', ServiceForm::class)
            ->name('services.create');

        Route::get('/services/{service}/edit', ServiceForm::class)
            ->name('services.edit');
        
        Route::get('/support-facilities', SupportFacilityIndex::class)
            ->name('support-facilities.index');

        Route::get('/support-facilities/create', SupportFacilityForm::class)
            ->name('support-facilities.create');

        Route::get('/support-facilities/{facility}/edit', SupportFacilityForm::class)
            ->name('support-facilities.edit');
    });
