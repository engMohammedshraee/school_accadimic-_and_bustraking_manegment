<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\BusController;
use App\Models\User;

Route::prefix('v1')->group(function () {
    Route::prefix('bus_locations')->group(function () {
        Route::post('/', [BusController::class, 'updatelocation']);
    });
});
Route::get('/users',function(){
 return response()->json([
  'users'=>User::all()
 ]) ;
});
