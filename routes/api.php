<?php

use App\Http\Controllers\Api\CartUpdateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CheckIfAppointmentIsReserved;
use App\Http\Controllers\Api\DepartAndDoctor;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();

});
Route::Post('cart/update/{id}',CartUpdateController::class)->name('api.cart.update');
Route::post('/check-appointment', CheckIfAppointmentIsReserved::class)->name('api.check.appointment');
Route::get('/doctorUpdate/{id}', DepartAndDoctor::class)->name('api.check.doctor');
