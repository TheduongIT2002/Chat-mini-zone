<?php

namespace App\Http\Controllers;

use App\Events\CallAnswered;
use App\Events\CallEnded;
use App\Events\CallInitiated;
use App\Events\WebRTCSignal;
use App\Models\Call;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CallController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }
    /**
     * Khởi tạo cuộc gọi mới
     */
    public function initiate(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'type' => 'required|in:audio,video',
        ]);

        // Không cho phép gọi chính mình
        if ($request->receiver_id == Auth::id()) {
            return response()->json(['error' => 'Cannot call yourself'], 400);
        }

        // Tạo cuộc gọi mới trong DB
        $call = Call::create([
            'caller_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'type' => $request->type,
            'status' => 'ringing',
        ]);

        // Load relationships
        $call->load(['caller', 'receiver']);

        \Log::info('🔥 Firebase: Creating call notification', [
            'call_id' => $call->id,
            'caller_id' => $call->caller_id,
            'receiver_id' => $call->receiver_id,
            'type' => $call->type,
        ]);

        // Tạo notification trong Firebase Realtime Database
        $this->firebaseService->createCallNotification($call->id, [
            'caller_id' => (string) $call->caller_id,
            'receiver_id' => (string) $call->receiver_id,
            'caller_name' => $call->caller->name,
            'caller_avatar' => $call->caller->avatar_url ?? '',
            'type' => $call->type,
            'status' => 'ringing',
        ]);

        // Optional: Vẫn broadcast qua Pusher nếu cần backward compatibility
        // broadcast(new CallInitiated($call))->toOthers();

        return response()->json([
            'success' => true,
            'call' => $call,
        ]);
    }

    /**
     * Trả lời cuộc gọi
     */
    public function answer(Request $request, $callId)
    {
        $call = Call::findOrFail($callId);

        // Chỉ người nhận mới có thể trả lời
        if ($call->receiver_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Cập nhật trạng thái trong DB
        $call->update([
            'status' => 'answered',
            'started_at' => now(),
        ]);

        // Cập nhật trạng thái trong Firebase
        $this->firebaseService->updateCallStatus($call->id, 'accepted');

        // Optional: Broadcast qua Pusher
        // broadcast(new CallAnswered($call))->toOthers();

        return response()->json([
            'success' => true,
            'call' => $call,
        ]);
    }

    /**
     * Kết thúc cuộc gọi
     */
    public function end(Request $request, $callId)
    {
        $call = Call::findOrFail($callId);

        // Chỉ người tham gia cuộc gọi mới có thể kết thúc
        if ($call->caller_id != Auth::id() && $call->receiver_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Cập nhật trạng thái trong DB
        $call->update([
            'status' => 'ended',
            'ended_at' => now(),
        ]);

        // Tính duration nếu đã started
        if ($call->started_at) {
            $call->calculateDuration();
        }

        // Cập nhật trạng thái trong Firebase
        $this->firebaseService->updateCallStatus($call->id, 'ended');

        // Clear signals
        $this->firebaseService->clearSignals($call->id);

        // Optional: Broadcast qua Pusher
        // $otherUserId = $call->caller_id == Auth::id() ? $call->receiver_id : $call->caller_id;
        // broadcast(new CallEnded($call->id, $otherUserId, 'ended'))->toOthers();

        return response()->json([
            'success' => true,
            'call' => $call,
        ]);
    }

    /**
     * Từ chối cuộc gọi
     */
    public function reject(Request $request, $callId)
    {
        $call = Call::findOrFail($callId);

        // Chỉ người nhận mới có thể từ chối
        if ($call->receiver_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $call->update([
            'status' => 'rejected',
        ]);

        // Cập nhật Firebase
        $this->firebaseService->updateCallStatus($call->id, 'rejected');

        // Optional: Broadcast qua Pusher
        // broadcast(new CallEnded($call->id, $call->caller_id, 'rejected'))->toOthers();

        return response()->json([
            'success' => true,
            'call' => $call,
        ]);
    }

    /**
     * Hủy cuộc gọi (caller hủy trước khi receiver trả lời)
     */
    public function cancel(Request $request, $callId)
    {
        $call = Call::findOrFail($callId);

        // Chỉ người gọi mới có thể hủy
        if ($call->caller_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $call->update([
            'status' => 'cancelled',
        ]);

        // Cập nhật Firebase
        $this->firebaseService->updateCallStatus($call->id, 'cancelled');

        // Optional: Broadcast qua Pusher
        // broadcast(new CallEnded($call->id, $call->receiver_id, 'cancelled'))->toOthers();

        return response()->json([
            'success' => true,
            'call' => $call,
        ]);
    }

    /**
     * Xử lý WebRTC signaling (offer, answer, ice-candidate)
     * Note: Firebase handles this directly from client-side now
     * This endpoint kept for backward compatibility
     */
    public function signal(Request $request, $callId)
    {
        $request->validate([
            'signal_type' => 'required|in:offer,answer,ice-candidate',
            'signal_data' => 'required',
        ]);

        $call = Call::findOrFail($callId);

        // Send signal via Firebase
        $this->firebaseService->sendSignal(
            $callId,
            Auth::id(),
            $request->signal_type,
            $request->signal_data
        );

        // Optional: Broadcast qua Pusher
        // $receiverId = $call->caller_id == Auth::id() ? $call->receiver_id : $call->caller_id;
        // broadcast(new WebRTCSignal($callId, $receiverId, $request->signal_type, $request->signal_data))->toOthers();

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * Lấy lịch sử cuộc gọi
     */
    public function history(Request $request)
    {
        $calls = Call::where('caller_id', Auth::id())
            ->orWhere('receiver_id', Auth::id())
            ->with(['caller', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($calls);
    }
}

