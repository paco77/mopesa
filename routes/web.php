<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Manufacturers\Index;
use App\Livewire\Manufacturers\Create;
use App\Livewire\Wheels\IndexWheel;
use App\Livewire\Wheels\CreateWheel;
use App\Livewire\Orders\IndexOrder;
use App\Livewire\Orders\CreateOrder;
use App\Livewire\Orders\ShowOrder;
use App\Http\Controllers\ApiController;

use App\Livewire\Operators\IndexOperator;
use App\Livewire\Users\IndexUser;
use App\Livewire\Wips\Index as IndexWip;


Route::get('/', function () {
    return view('auth.login');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('manufacturers', Index::class)
    ->middleware(['auth', 'verified'])
    ->name('manufacturers.index');

Route::get('manufacturers/create', Create::class)
    ->middleware(['auth', 'verified'])
    ->name('manufacturers.create');

Route::get('Orders', IndexWheel::class)
    ->middleware(['auth', 'verified'])
    ->name('wheels.index');

Route::get('wheels/create', CreateWheel::class)
    ->middleware(['auth', 'verified'])
    ->name('wheels.create');

Route::get('wips', IndexWip::class)
    ->middleware(['auth', 'verified'])
    ->name('wips.index');

Route::get('orders', IndexOrder::class)
    ->middleware(['auth', 'verified'])
    ->name('orders.index');

Route::get('orders/create', CreateOrder::class)
    ->middleware(['auth', 'verified'])
    ->name('orders.create');

Route::get('orders/{order}', ShowOrder::class)
    ->middleware(['auth', 'verified'])
    ->name('orders.show');

Route::get('operators', IndexOperator::class)
    ->middleware(['auth', 'verified'])
    ->name('operators.index');

Route::get('users', IndexUser::class)
    ->middleware(['auth', 'verified'])
    ->name('users.index');

Route::get('api/orders', [ApiController::class , 'orders']);
Route::middleware('api')->prefix('api')->group(function () {

});

require __DIR__ . '/settings.php';
