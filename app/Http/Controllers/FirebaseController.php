<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Log;

class FirebaseController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    /**
     * Get Firebase custom token for authenticated user
     */
    public function getCustomToken(Request $request)
    {
        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            // Create custom token with user claims
            $customToken = $this->firebaseService->createCustomToken(
                (string) $user->id,
                [
                    'name' => $user->name,
                    'email' => $user->email,
                ]
            );

            if (!$customToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create Firebase token (Firebase service not initialized). Check FIREBASE_CREDENTIALS and FIREBASE_DATABASE_URL.'
                ], 500);
            }

            Log::info('🔥 Firebase custom token created', ['user_id' => $user->id]);

            return response()->json([
                'success' => true,
                'token' => $customToken,
                'user_id' => $user->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Firebase token error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get Firebase configuration for frontend
     */
    public function getConfig()
    {
        return response()->json([
            'success' => true,
            'config' => [
                'apiKey' => env('FIREBASE_API_KEY'),
                'authDomain' => env('FIREBASE_AUTH_DOMAIN'),
                'databaseURL' => env('FIREBASE_DATABASE_URL'),
                'projectId' => env('FIREBASE_PROJECT_ID'),
                'storageBucket' => env('FIREBASE_STORAGE_BUCKET'),
                'messagingSenderId' => env('FIREBASE_MESSAGING_SENDER_ID'),
                'appId' => env('FIREBASE_APP_ID'),
            ]
        ]);
    }
}

