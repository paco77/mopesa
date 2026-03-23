<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::post('/order/status', [ApiController::class, 'updateStatus']); 
Route::get('/orders',[ApiController::class, 'orders']); 
/*Route::get('/orders', function(){
  return response()->json([
        'success' => true,
        'data' => [
            [
                'id' => 1,
                'wheel_type' => 'WIP',
                'pressure_min' => 120,
                'pressure_max' => 180,
                'manufacturer' => 'ACME Wheels',
                'manufacture_date' => '2025-01-10',
                'design' => 'Industrial',
                'class' => 'A',
                'serial_number' => 'SN-98213',
                'wheel_identifier' => 'WH-001',
                'tape_size' => 'XL',
                'wheel_distance' => 145.5,
                'axle_id' => 'AX-778',
                'size' => '36',
                'grade' => 'Premium',
                'created_at' => '2025-02-01 10:45:22',
            ]
        ]
    ]);
});*/
