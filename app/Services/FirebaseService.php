<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Database;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    protected $auth;
    protected $database;
    protected $factory;

    public function __construct()
    {
        try {
            $credentialsPath = env('FIREBASE_CREDENTIALS');
            if (!$credentialsPath) {
                // Fallback to package config (config/firebase.php)
                $credentialsPath = config('firebase.projects.app.credentials');
            } else {
                // If env uses a relative path, resolve it from base_path
                $credentialsPath = base_path($credentialsPath);
            }

            if (!$credentialsPath || !is_string($credentialsPath) || !file_exists($credentialsPath)) {
                throw new \RuntimeException('Firebase credentials file not found. Set FIREBASE_CREDENTIALS or place credentials at config(firebase.projects.app.credentials). Resolved path: ' . (string) $credentialsPath);
            }

            $databaseUrl = env('FIREBASE_DATABASE_URL') ?: config('firebase.projects.app.database.url');
            if (!$databaseUrl) {
                throw new \RuntimeException('FIREBASE_DATABASE_URL is not set.');
            }

            $this->factory = (new Factory)
                ->withServiceAccount($credentialsPath)
                ->withDatabaseUri($databaseUrl);

            $this->auth = $this->factory->createAuth();
            $this->database = $this->factory->createDatabase();
        } catch (\Exception $e) {
            Log::error('Firebase initialization error: ' . $e->getMessage());
            $this->auth = null;
            $this->database = null;
        }
    }

    /**
     * Create custom token for user authentication
     */
    public function createCustomToken($userId, array $claims = [])
    {
        try {
            if (!$this->auth) {
                throw new \RuntimeException('Firebase Auth is not initialized. Check Firebase credentials and FIREBASE_DATABASE_URL.');
            }
            $customToken = $this->auth->createCustomToken($userId, $claims);
            return $customToken->toString();
        } catch (\Exception $e) {
            Log::error('Error creating Firebase custom token: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get database reference
     */
    public function database()
    {
        if (!$this->database) {
            throw new \RuntimeException('Firebase Database is not initialized. Check Firebase credentials and FIREBASE_DATABASE_URL.');
        }
        return $this->database;
    }

    /**
     * Create or update call notification
     */
    public function createCallNotification($callId, array $data)
    {
        try {
            $reference = $this->database->getReference('calls/' . $callId);
            $reference->set([
                'call_id' => $callId,
                'caller_id' => $data['caller_id'],
                'receiver_id' => $data['receiver_id'],
                'caller_name' => $data['caller_name'] ?? '',
                'caller_avatar' => $data['caller_avatar'] ?? '',
                'type' => $data['type'], // 'audio' or 'video'
                'status' => $data['status'], // 'ringing', 'accepted', 'ended', 'cancelled'
                'created_at' => time(),
                'updated_at' => time(),
            ]);

            Log::info('🔥 Firebase: Call notification created', [
                'call_id' => $callId,
                'receiver_id' => $data['receiver_id'],
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Firebase: Error creating call notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update call status
     */
    public function updateCallStatus($callId, $status)
    {
        try {
            $reference = $this->database->getReference('calls/' . $callId);
            $reference->update([
                'status' => $status,
                'updated_at' => time(),
            ]);

            Log::info('🔥 Firebase: Call status updated', [
                'call_id' => $callId,
                'status' => $status,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Firebase: Error updating call status: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete call notification
     */
    public function deleteCall($callId)
    {
        try {
            $reference = $this->database->getReference('calls/' . $callId);
            $reference->remove();

            Log::info('🔥 Firebase: Call deleted', ['call_id' => $callId]);

            return true;
        } catch (\Exception $e) {
            Log::error('Firebase: Error deleting call: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send WebRTC signal (offer/answer/ICE candidate)
     */
    public function sendSignal($callId, $senderId, $type, $data)
    {
        try {
            $reference = $this->database->getReference('signals/' . $callId);
            $signalRef = $reference->push([
                'sender_id' => $senderId,
                'type' => $type, // 'offer', 'answer', 'ice-candidate'
                'data' => $data,
                'timestamp' => time(),
            ]);

            Log::info('🔥 Firebase: Signal sent', [
                'call_id' => $callId,
                'type' => $type,
            ]);

            return $signalRef->getKey();
        } catch (\Exception $e) {
            Log::error('Firebase: Error sending signal: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Clear signals after call ends
     */
    public function clearSignals($callId)
    {
        try {
            $reference = $this->database->getReference('signals/' . $callId);
            $reference->remove();

            Log::info('🔥 Firebase: Signals cleared', ['call_id' => $callId]);

            return true;
        } catch (\Exception $e) {
            Log::error('Firebase: Error clearing signals: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Set user online status
     */
    public function setUserOnline($userId, $isOnline = true)
    {
        try {
            $reference = $this->database->getReference('presence/' . $userId);
            $reference->set([
                'online' => $isOnline,
                'last_seen' => time(),
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Firebase: Error setting user status: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Setup disconnect handler for presence
     */
    public function setupDisconnectHandler($userId)
    {
        try {
            $reference = $this->database->getReference('presence/' . $userId);
            
            // Set offline on disconnect
            $reference->onDisconnect()->set([
                'online' => false,
                'last_seen' => time(),
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Firebase: Error setting disconnect handler: ' . $e->getMessage());
            return false;
        }
    }
}

