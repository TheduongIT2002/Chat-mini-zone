<?php

namespace App\Services;

use App\Models\AiGeneratedAvatar;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;

class AiAvatarService
{
    // Hugging Face API endpoints (FREE)
    private const HUGGING_FACE_API = 'https://api-inference.huggingface.co/models/';
    
    // Available AI models for different styles (VERIFIED WORKING 2025)
    // Using FLUX models - latest and best quality from Hugging Face
    private const MODELS = [
        'realistic' => 'black-forest-labs/FLUX.1-dev',        // Best quality, slower
        'anime' => 'black-forest-labs/FLUX.1-schnell',        // Fast generation
        'cyberpunk' => 'black-forest-labs/FLUX.1-schnell',    // Fast generation
        'artistic' => 'black-forest-labs/FLUX.1-dev',         // Best quality
        'chibi' => 'black-forest-labs/FLUX.1-schnell',        // Fast generation
        'fantasy' => 'black-forest-labs/FLUX.1-dev',          // Best quality
        'pixel' => 'black-forest-labs/FLUX.1-schnell',        // Fast generation
        'oil_painting' => 'black-forest-labs/FLUX.1-dev',     // Best quality
    ];

    // Style-specific prompt enhancements
    private const STYLE_PROMPTS = [
        'realistic' => 'professional portrait photo, high quality, detailed face, studio lighting, 8k resolution',
        'anime' => 'anime style portrait, detailed anime face, vibrant colors, manga style, highly detailed',
        'cyberpunk' => 'cyberpunk style portrait, neon lights, futuristic, sci-fi, detailed, trending on artstation',
        'artistic' => 'artistic portrait, creative style, detailed, masterpiece, professional art',
        'chibi' => 'cute chibi style character, kawaii, adorable, big eyes, simple background',
        'fantasy' => 'fantasy portrait, magical, ethereal, mystical lighting, detailed',
        'pixel' => 'pixel art portrait, 16-bit style, retro gaming aesthetic, colorful',
        'oil_painting' => 'oil painting portrait, classical art style, renaissance style, detailed brushstrokes',
    ];

    /**
     * Generate AI avatar from text prompt
     */
    public function generateAvatar($userId, $prompt, $style = 'realistic')
    {
        $startTime = time();

        try {
            // Get model for the selected style
            $model = self::MODELS[$style] ?? self::MODELS['realistic'];
            
            // Enhance prompt with style-specific details
            $enhancedPrompt = $this->enhancePrompt($prompt, $style);
            
            // Call Hugging Face API
            $imageData = $this->callHuggingFaceApi($model, $enhancedPrompt);
            
            if (!$imageData) {
                throw new Exception('Failed to generate image from AI service');
            }
            
            // Save the generated image
            $imagePath = $this->saveGeneratedImage($imageData, $userId);
            
            // Calculate generation time
            $generationTime = time() - $startTime;
            
            // Save to database
            $aiAvatar = AiGeneratedAvatar::create([
                'user_id' => $userId,
                'prompt' => $prompt,
                'style' => $style,
                'image_path' => $imagePath,
                'model_used' => $model,
                'is_current_avatar' => false,
                'generation_time' => $generationTime,
            ]);
            
            return [
                'status' => 200,
                'success' => true,
                'message' => 'Avatar generated successfully!',
                'data' => [
                    'id' => $aiAvatar->id,
                    'image_url' => $aiAvatar->image_url,
                    'prompt' => $aiAvatar->prompt,
                    'style' => $aiAvatar->style,
                    'generation_time' => $aiAvatar->generation_time,
                ]
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 500,
                'success' => false,
                'message' => 'Failed to generate avatar: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Call Hugging Face API to generate image
     */
    private function callHuggingFaceApi($model, $prompt)
    {
        try {
            // Get API token from .env (required for Hugging Face)
            $apiToken = env('HUGGING_FACE_API_TOKEN');
            
            if (!$apiToken) {
                throw new Exception('Hugging Face API token is required. Please add HUGGING_FACE_API_TOKEN to your .env file. Get it free at: https://huggingface.co/settings/tokens');
            }

            $response = Http::timeout(60)
                ->withOptions([
                    'verify' => false, // Disable SSL verification (fix for Windows/Laragon)
                ])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $apiToken,
                ])
                ->post(self::HUGGING_FACE_API . $model, [
                    'inputs' => $prompt,
                    'options' => [
                        'wait_for_model' => true,
                        'use_cache' => false,
                    ]
                ]);

            if ($response->successful()) {
                return $response->body();
            }

            // If model is loading, retry after a few seconds
            if ($response->status() === 503) {
                sleep(5);
                return $this->callHuggingFaceApi($model, $prompt);
            }

            // Better error message for 401
            if ($response->status() === 401) {
                throw new Exception('Invalid API token. Please check your HUGGING_FACE_API_TOKEN in .env file');
            }

            // Better error message for 404
            if ($response->status() === 404) {
                throw new Exception('Model not found: ' . $model . '. The model may not exist or is not public.');
            }

            // Log response for debugging
            \Log::error('Hugging Face API Error', [
                'status' => $response->status(),
                'model' => $model,
                'body' => $response->body(),
            ]);

            throw new Exception('API returned status: ' . $response->status() . ' for model: ' . $model);
            
        } catch (Exception $e) {
            throw new Exception('API call failed: ' . $e->getMessage());
        }
    }

    /**
     * Enhance prompt with style-specific details
     */
    private function enhancePrompt($prompt, $style)
    {
        $styleEnhancement = self::STYLE_PROMPTS[$style] ?? self::STYLE_PROMPTS['realistic'];
        
        // Add negative prompts to improve quality
        $negativePrompts = 'low quality, blurry, distorted, deformed, ugly, bad anatomy';
        
        return $prompt . ', ' . $styleEnhancement . '. Negative: ' . $negativePrompts;
    }

    /**
     * Save generated image to storage
     */
    private function saveGeneratedImage($imageData, $userId)
    {
        $fileName = 'ai_avatar_' . $userId . '_' . Str::random(10) . '.png';
        $path = 'ai-avatars/' . $userId . '/' . $fileName;
        
        Storage::disk('public')->put($path, $imageData);
        
        return $path;
    }

    /**
     * Set AI generated avatar as profile avatar
     */
    public function setAsAvatar($avatarId, $userId)
    {
        try {
            $aiAvatar = AiGeneratedAvatar::where('id', $avatarId)
                ->where('user_id', $userId)
                ->firstOrFail();
            
            // Update all previous avatars to not current
            AiGeneratedAvatar::where('user_id', $userId)
                ->update(['is_current_avatar' => false]);
            
            // Set this avatar as current
            $aiAvatar->is_current_avatar = true;
            $aiAvatar->save();
            
            // Update user's avatar
            $user = User::find($userId);
            $user->avatar = $aiAvatar->image_path;
            $user->save();
            
            return [
                'status' => 200,
                'success' => true,
                'message' => 'Avatar updated successfully!',
                'data' => [
                    'avatar_url' => $aiAvatar->image_url
                ]
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 500,
                'success' => false,
                'message' => 'Failed to set avatar: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get user's AI avatar history
     */
    public function getHistory($userId, $limit = 20)
    {
        try {
            $avatars = AiGeneratedAvatar::where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($avatar) {
                    return [
                        'id' => $avatar->id,
                        'image_url' => $avatar->image_url,
                        'prompt' => $avatar->prompt,
                        'style' => $avatar->style,
                        'is_current' => $avatar->is_current_avatar,
                        'created_at' => $avatar->created_at->diffForHumans(),
                    ];
                });
            
            return [
                'status' => 200,
                'success' => true,
                'data' => $avatars
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 500,
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Delete AI generated avatar
     */
    public function deleteAvatar($avatarId, $userId)
    {
        try {
            $aiAvatar = AiGeneratedAvatar::where('id', $avatarId)
                ->where('user_id', $userId)
                ->firstOrFail();
            
            // Delete image file
            Storage::disk('public')->delete($aiAvatar->image_path);
            
            // Delete database record
            $aiAvatar->delete();
            
            return [
                'status' => 200,
                'success' => true,
                'message' => 'Avatar deleted successfully!',
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 500,
                'success' => false,
                'message' => 'Failed to delete avatar: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get available styles
     */
    public function getAvailableStyles()
    {
        return [
            ['value' => 'realistic', 'label' => 'Realistic Photo', 'icon' => '📸'],
            ['value' => 'anime', 'label' => 'Anime/Manga', 'icon' => '🎌'],
            ['value' => 'cyberpunk', 'label' => 'Cyberpunk', 'icon' => '🤖'],
            ['value' => 'artistic', 'label' => 'Artistic', 'icon' => '🎨'],
            ['value' => 'chibi', 'label' => 'Chibi/Cute', 'icon' => '😊'],
            ['value' => 'fantasy', 'label' => 'Fantasy', 'icon' => '🔮'],
            ['value' => 'pixel', 'label' => 'Pixel Art', 'icon' => '👾'],
            ['value' => 'oil_painting', 'label' => 'Oil Painting', 'icon' => '🖼️'],
        ];
    }
}

