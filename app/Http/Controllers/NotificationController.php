<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get all notifications for current user
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $notifications = $this->notificationService->getUserNotifications(auth()->id(), $perPage);
            
            return response()->json([
                'status' => 200,
                'message' => 'Notifications retrieved successfully',
                'data' => $notifications,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error fetching notifications',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get unread notifications count
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function unreadCount()
    {
        try {
            $count = $this->notificationService->getUnreadCount(auth()->id());
            
            return response()->json([
                'status' => 200,
                'count' => $count,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error fetching unread count',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark a notification as read
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsRead($id)
    {
        try {
            $notification = $this->notificationService->markAsRead($id, auth()->id());
            
            if (!$notification) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Notification not found',
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Notification marked as read',
                'data' => $notification,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error marking notification as read',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAllAsRead()
    {
        try {
            $count = $this->notificationService->markAllAsRead(auth()->id());
            
            return response()->json([
                'status' => 200,
                'message' => 'All notifications marked as read',
                'count' => $count,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error marking all notifications as read',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a notification
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $deleted = $this->notificationService->deleteNotification($id, auth()->id());
            
            if (!$deleted) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Notification not found',
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Notification deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error deleting notification',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete all notifications
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyAll()
    {
        try {
            $count = $this->notificationService->deleteAllNotifications(auth()->id());
            
            return response()->json([
                'status' => 200,
                'message' => 'All notifications deleted successfully',
                'count' => $count,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error deleting all notifications',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

