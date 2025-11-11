<?php

namespace App\Http\Controllers;

use App\Services\AiAvatarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AiAvatarController extends Controller
{
    protected $aiAvatarService;

    public function __construct(AiAvatarService $aiAvatarService)
    {
        $this->aiAvatarService = $aiAvatarService;
    }

    /**
     * Generate AI avatar from text prompt
     */
    public function generate(Request $request)
    {
        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'prompt' => 'required|string|min:3|max:500',
                'style' => 'required|string|in:realistic,anime,cyberpunk,artistic,chibi,fantasy,pixel,oil_painting',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 400,
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $userId = auth()->id();
            $prompt = $request->input('prompt');
            $style = $request->input('style');

            // Tạo avatar từ AI
            $result = $this->aiAvatarService->generateAvatar($userId, $prompt, $style);

            return response()->json($result, $result['status']);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Đặt avatar AI đã tạo làm avatar hiện tại
     */
    public function setAsAvatar(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'avatar_id' => 'required|integer|exists:ai_generated_avatars,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 400,
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $avatarId = $request->input('avatar_id');
            $userId = auth()->id();

            $result = $this->aiAvatarService->setAsAvatar($avatarId, $userId);

            return response()->json($result, $result['status']);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy lịch sử avatar AI của người dùng
     */
    public function history(Request $request)
    {
        try {
            $userId = auth()->id();
            $limit = $request->input('limit', 20);

            $result = $this->aiAvatarService->getHistory($userId, $limit);

            return response()->json($result, $result['status']);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xóa avatar AI đã tạo
     */
    public function delete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'avatar_id' => 'required|integer|exists:ai_generated_avatars,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 400,
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $avatarId = $request->input('avatar_id');
            $userId = auth()->id();

            $result = $this->aiAvatarService->deleteAvatar($avatarId, $userId);

            return response()->json($result, $result['status']);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy danh sách các kiểu avatar AI có sẵn
     */
    public function getStyles()
    {
        try {
            $styles = $this->aiAvatarService->getAvailableStyles();

            return response()->json([
                'status' => 200,
                'success' => true,
                'data' => $styles
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tải xuống avatar AI đã tạo
     */
    public function download($avatarId)
    {
        try {
            $userId = auth()->id();
            
            $avatar = \App\Models\AiGeneratedAvatar::where('id', $avatarId)
                ->where('user_id', $userId)
                ->firstOrFail();

            $filePath = storage_path('app/public/' . $avatar->image_path);

            if (!file_exists($filePath)) {
                return response()->json([
                    'status' => 404,
                    'success' => false,
                    'message' => 'File not found'
                ], 404);
            }

            return response()->download($filePath, 'ai_avatar_' . $avatarId . '.png');

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
}
