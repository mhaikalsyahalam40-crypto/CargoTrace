<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarrierApiController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\LocationApiController;
use App\Http\Controllers\Api\ShipmentApiController;
use App\Http\Controllers\Api\ShipmentExceptionApiController;
use App\Http\Controllers\Api\TrackingEventApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CargoTrace REST API Routes  (Sanctum token authentication)
|--------------------------------------------------------------------------
|
| All authenticated routes require: Authorization: Bearer <token>
|
| Public endpoints: POST /api/register, POST /api/login
|
*/

// -------------------------------------------------------------------------
// Public Auth
// -------------------------------------------------------------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// -------------------------------------------------------------------------
// Authenticated Routes
// -------------------------------------------------------------------------
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user',    [AuthController::class, 'me']);

    // ---- Shipments -------------------------------------------------------
    Route::apiResource('shipments', ShipmentApiController::class);
    Route::get('/shipments/{shipment}/eta',              [ShipmentApiController::class, 'eta']);
    Route::get('/shipments/{shipment}/weather',          [ShipmentApiController::class, 'weather']);
    Route::get('/shipments/{shipment}/current-location', [ShipmentApiController::class, 'currentLocation']);
    Route::get('/track/{shipmentNumber}',                [ShipmentApiController::class, 'track']);

    // ---- Tracking Events -------------------------------------------------
    Route::apiResource('tracking-events', TrackingEventApiController::class)->except(['update']);

    // ---- Shipment Exceptions ----------------------------------------------
    Route::apiResource('shipment-exceptions', ShipmentExceptionApiController::class)->except(['destroy']);

    // ---- Carriers (read-only for non-admin) ------------------------------
    Route::apiResource('carriers', CarrierApiController::class)->only(['index', 'show']);

    // ---- Locations -------------------------------------------------------
    Route::apiResource('locations', LocationApiController::class)->only(['index', 'show']);
    Route::post('/locations/geocode', [LocationApiController::class, 'geocode']);

    // ---- Dashboard -------------------------------------------------------
    Route::get('/dashboard/metrics', [DashboardApiController::class, 'metrics']);
});
