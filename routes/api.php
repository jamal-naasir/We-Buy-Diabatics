<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShipStationWebhookController;


//make a test url for api

Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});

Route::post('/webhook/shipstation', [ShipStationWebhookController::class, 'handle']);

Route::post('/webhook/shipstation/item/shipped', [ShipStationWebhookController::class, 'handle']);

Route::post('/webhook/shipstation/shipped', [ShipStationWebhookController::class, 'handle']);

Route::post('/webhook/shipstation/fullfilled', [ShipStationWebhookController::class, 'handle']);
