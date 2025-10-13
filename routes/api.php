<?php

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API  địa chỉ  Việt Nam
Route::get('/get-province/{id}', function ($id) {
    $client = new Client();
    $response = $client->request('GET', 'https://provinces.open-api.vn/api/p/' . $id . '?depth=2');
    return response()->json(json_decode($response->getBody()->getContents()), $response->getStatusCode());
});

Route::get('/get-district/{id}', function ($id) {
    $client = new Client();
    $response = $client->request('GET', 'https://provinces.open-api.vn/api/d/' . $id . '?depth=2');
    return response()->json(json_decode($response->getBody()->getContents()), $response->getStatusCode());
});
