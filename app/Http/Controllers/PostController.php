<?php

namespace App\Http\Controllers;

use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    /**
     * Get posts by user (for profile page)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserPosts(Request $request)
    {
        try {
            $userId = $request->input('user_id', auth()->id());
            $perPage = $request->input('per_page', 10);
            
            $posts = $this->postService->getUserPosts($userId, $perPage);
            
            return response()->json([
                'status' => 200,
                'message' => 'Posts retrieved successfully',
                'data' => $posts,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error fetching posts',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new post
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string',
            'post_type' => 'nullable|string|in:text,image,video',
            'visibility' => 'nullable|string|in:private,followers,public',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $data = $request->only(['content', 'post_type', 'visibility', 'group_id']);
            $images = $request->file('images') ?? [];
            
            $post = $this->postService->createPost($data, $images);
            
            return response()->json([
                'status' => 201,
                'message' => 'Post created successfully',
                'data' => $post,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error creating post',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a post
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'nullable|string',
            'visibility' => 'nullable|string|in:private,followers,public',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $data = $request->only(['content', 'visibility']);
            $post = $this->postService->updatePost($id, $data);
            
            return response()->json([
                'status' => 200,
                'message' => 'Post updated successfully',
                'data' => $post,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error updating post',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a post
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $this->postService->deletePost($id);
            
            return response()->json([
                'status' => 200,
                'message' => 'Post deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error deleting post',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Toggle like on a post
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleLike($id)
    {
        try {
            $result = $this->postService->toggleLike($id);
            
            return response()->json([
                'status' => 200,
                'message' => $result['is_liked'] ? 'Post liked' : 'Post unliked',
                'data' => $result,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error toggling like',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get post detail
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $post = $this->postService->getPostDetail($id);
            
            return response()->json([
                'status' => 200,
                'message' => 'Post retrieved successfully',
                'data' => $post,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error fetching post',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Add comment to a post
     * 
     * @param Request $request
     * @param int $postId
     * @return \Illuminate\Http\JsonResponse
     */
    public function addComment(Request $request, $postId)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
            'content' => 'nullable|string|max:1000', // Backward compatibility
            'parent_id' => 'nullable|integer|exists:comments,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $comment = $this->postService->addComment($postId, $request->only(['message', 'content', 'parent_id']));
            
            return response()->json([
                'status' => 201,
                'message' => 'Comment added successfully',
                'data' => $comment,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error adding comment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a comment
     * 
     * @param int $commentId
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteComment($commentId)
    {
        try {
            $this->postService->deleteComment($commentId);
            
            return response()->json([
                'status' => 200,
                'message' => 'Comment deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error deleting comment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Share a post
     * 
     * @param Request $request
     * @param int $postId
     * @return \Illuminate\Http\JsonResponse
     */
    public function sharePost(Request $request, $postId)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $share = $this->postService->sharePost($postId, $request->input('content'));
            
            return response()->json([
                'status' => 201,
                'message' => 'Post shared successfully',
                'data' => $share,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error sharing post',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show newsfeed page
     * 
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        // If it's an AJAX request, return JSON data
        if ($request->ajax() || $request->wantsJson()) {
            try {
                $perPage = $request->input('per_page', 10);
                $posts = $this->postService->getNewsfeed($perPage);
                
                return response()->json([
                    'status' => 200,
                    'message' => 'Newsfeed retrieved successfully',
                    'data' => $posts,
                ], 200);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 500,
                    'message' => 'Error fetching newsfeed',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }
        
        // Otherwise, return the view
        return view('websites.pages.posts.newsfeed', [
            'page_title' => 'Newsfeed'
        ]);
    }

    /**
     * Get feed for timeline
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFeed(Request $request)
    {
        try {
            $perPage = $request->input('per_page', 10);
            $posts = $this->postService->getFeed($perPage);
            
            return response()->json([
                'status' => 200,
                'message' => 'Feed retrieved successfully',
                'data' => $posts,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error fetching feed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

