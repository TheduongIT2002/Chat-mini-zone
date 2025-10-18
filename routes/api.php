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

// Avatar AI Routes
Route::group(['prefix' => 'ai-avatar', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/generate', [\App\Http\Controllers\AiAvatarController::class, 'generate'])->name('ai-avatar.generate');
    Route::post('/set-avatar', [\App\Http\Controllers\AiAvatarController::class, 'setAsAvatar'])->name('ai-avatar.set');
    Route::get('/history', [\App\Http\Controllers\AiAvatarController::class, 'history'])->name('ai-avatar.history');
    Route::delete('/delete', [\App\Http\Controllers\AiAvatarController::class, 'delete'])->name('ai-avatar.delete');
    Route::get('/styles', [\App\Http\Controllers\AiAvatarController::class, 'getStyles'])->name('ai-avatar.styles');
    Route::get('/download/{avatarId}', [\App\Http\Controllers\AiAvatarController::class, 'download'])->name('ai-avatar.download');
});

// Lấy danh sách tất cả tỉnh thành
Route::get('/get-provinces', function () {
    try {
    
        $provinces = \Cache::remember('provinces_vn', 60 * 60 * 24, function () {
            $client = new Client(['timeout' => 10]);
            $response = $client->request('GET', 'https://provinces.open-api.vn/api/p/');
            return json_decode($response->getBody()->getContents());
        });
        
        return response()->json($provinces, 200);
    } catch (\Exception $e) {
        \Log::error('Error fetching provinces: ' . $e->getMessage());
        return response()->json([
            'error' => 'Không thể tải danh sách tỉnh thành',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Lấy chi tiết tỉnh thành (bao gồm quận huyện)
Route::get('/get-province/{id}', function ($id) {
    try {
        // Cache 24 giờ
        $province = \Cache::remember('province_' . $id, 60 * 60 * 24, function () use ($id) {
            $client = new Client(['timeout' => 10]);
            $response = $client->request('GET', 'https://provinces.open-api.vn/api/p/' . $id . '?depth=2');
            return json_decode($response->getBody()->getContents());
        });
        
        return response()->json($province, 200);
    } catch (\Exception $e) {
        \Log::error('Error fetching province ' . $id . ': ' . $e->getMessage());
        return response()->json([
            'error' => 'Không thể tải danh sách quận/huyện',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Lấy chi tiết quận huyện (bao gồm phường xã)
Route::get('/get-district/{id}', function ($id) {
    try {
      
        $district = \Cache::remember('district_' . $id, 60 * 60 * 24, function () use ($id) {
            $client = new Client(['timeout' => 10]);
            $response = $client->request('GET', 'https://provinces.open-api.vn/api/d/' . $id . '?depth=2');
            return json_decode($response->getBody()->getContents());
        });
        
        return response()->json($district, 200);
    } catch (\Exception $e) {
        \Log::error('Error fetching district ' . $id . ': ' . $e->getMessage());
        return response()->json([
            'error' => 'Không thể tải danh sách phường/xã',
            'message' => $e->getMessage()
        ], 500);
    }
});



