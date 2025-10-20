<?php

namespace App\Services;

use App\Models\Post;
use App\Models\PostImage;
use App\Models\Like;
use App\Models\Comment;
use App\Events\CommentAdded;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;

class PostService
{
    /**
     * Get posts by user with pagination
     * 
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getUserPosts($userId, $perPage = 10)
    {
        try {
            $posts = Post::with(['user', 'images', 'comments', 'likes'])
                ->byUser($userId)
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
            
            return $posts;
        } catch (Exception $e) {
            throw new Exception("Error fetching user posts: " . $e->getMessage());
        }
    }

    /**
     * Create a new post
     * 
     * @param array $data
     * @param array $images
     * @return Post
     */
    public function createPost($data, $images = [])
    {
        DB::beginTransaction();
        try {
            // Create post
            $post = Post::create([
                'user_id' => auth()->id(),
                'group_id' => $data['group_id'] ?? null,
                'title' => null, // Remove title field
                'content' => $data['content'],
                'post_type' => $data['post_type'] ?? 'text',
                'visibility' => $data['visibility'] ?? 'public',
            ]);

            // Upload and save images if any
            if (!empty($images)) {
                foreach ($images as $image) {
                    $path = $image->store('posts', 'public');
                    
                    PostImage::create([
                        'post_id' => $post->id,
                        'path' => 'storage/' . $path,
                        'media_type' => $image->getMimeType(),
                    ]);
                }
            }

            DB::commit();
            return $post->load(['user', 'images']);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error creating post: " . $e->getMessage());
        }
    }

    /**
     * Update a post
     * 
     * @param int $postId
     * @param array $data
     * @return Post
     */
    public function updatePost($postId, $data)
    {
        try {
            $post = Post::findOrFail($postId);
            
            // Check if user owns the post
            if ($post->user_id !== auth()->id()) {
                throw new Exception("Unauthorized to update this post");
            }

            $post->update([
                'content' => $data['content'] ?? $post->content,
                'visibility' => $data['visibility'] ?? $post->visibility,
            ]);

            return $post->load(['user', 'images']);
        } catch (Exception $e) {
            throw new Exception("Error updating post: " . $e->getMessage());
        }
    }

    /**
     * Delete a post
     * 
     * @param int $postId
     * @return bool
     */
    public function deletePost($postId)
    {
        DB::beginTransaction();
        try {
            $post = Post::findOrFail($postId);
            
            // Check if user owns the post
            if ($post->user_id !== auth()->id()) {
                throw new Exception("Unauthorized to delete this post");
            }

            // Delete images from storage
            foreach ($post->images as $image) {
                $imagePath = str_replace('storage/', '', $image->path);
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $image->delete();
            }

            // Soft delete post
            $post->delete();

            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error deleting post: " . $e->getMessage());
        }
    }

    /**
     * Toggle like on a post
     * 
     * @param int $postId
     * @return array
     */
    public function toggleLike($postId)
    {
        try {
            $post = Post::findOrFail($postId);
            $userId = auth()->id();

            $like = Like::where('post_id', $postId)
                ->where('user_id', $userId)
                ->first();

            if ($like) {
                // Unlike
                $like->delete();
                $post->decrementLikeCount();
                $isLiked = false;
            } else {
                // Like
                Like::create([
                    'post_id' => $postId,
                    'user_id' => $userId,
                ]);
                $post->incrementLikeCount();
                $isLiked = true;
            }

            return [
                'is_liked' => $isLiked,
                'like_count' => $post->fresh()->like_count,
            ];
        } catch (Exception $e) {
            throw new Exception("Error toggling like: " . $e->getMessage());
        }
    }

    /**
     * Get post detail
     * 
     * @param int $postId
     * @return Post
     */
    public function getPostDetail($postId)
    {
        try {
            $post = Post::with(['user', 'images', 'comments.user', 'likes'])
                ->findOrFail($postId);
            
            return $post;
        } catch (Exception $e) {
            throw new Exception("Error fetching post detail: " . $e->getMessage());
        }
    }

    /**
     * Add a comment to a post
     * 
     * @param int $postId
     * @param array $data
     * @return Comment
     */
    public function addComment($postId, $data)
    {
        DB::beginTransaction();
        try {
            $post = Post::findOrFail($postId);
            
            $comment = Comment::create([
                'post_id' => $postId,
                'user_id' => auth()->id(),
                'message' => $data['message'] ?? $data['content'] ?? '', 
                'parent_id' => $data['parent_id'] ?? null,
            ]);

            // Increment comments count
            $post->increment('comments_count');

            // Trigger event to create notification
            event(new CommentAdded($comment->load('user'), $post->load('user')));

            DB::commit();
            return $comment;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error adding comment: " . $e->getMessage());
        }
    }

    /**
     * Delete a comment
     * 
     * @param int $commentId
     * @return bool
     */
    public function deleteComment($commentId)
    {
        DB::beginTransaction();
        try {
            $comment = Comment::findOrFail($commentId);
            
            // Check if user owns the comment
            if ($comment->user_id !== auth()->id()) {
                throw new Exception("Unauthorized to delete this comment");
            }

            $post = $comment->post;
            
            // Delete replies first
            $totalDeleted = Comment::where('parent_id', $commentId)->count();
            Comment::where('parent_id', $commentId)->delete();
            
            // Delete the comment
            $comment->delete();
            $totalDeleted++; // Include the parent comment

            // Decrement comments count
            $post->decrement('comments_count', $totalDeleted);

            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error deleting comment: " . $e->getMessage());
        }
    }

    /**
     * Share a post
     * 
     * @param int $postId
     * @param string|null $content
     * @return Post
     */
    public function sharePost($postId, $content = null)
    {
        DB::beginTransaction();
        try {
            $originalPost = Post::findOrFail($postId);
            
            // Create a new post as a share
            $sharedPost = Post::create([
                'user_id' => auth()->id(),
                'title' => null, // Remove title field
                'content' => $content ?? $originalPost->content,
                'post_type' => 'shared',
                'visibility' => 'public',
                'group_id' => null,
            ]);

            // Increment shares count on original post
            $originalPost->increment('shares_count');

            DB::commit();
            return $sharedPost->load(['user', 'images']);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error sharing post: " . $e->getMessage());
        }
    }

    /**
     * Get newsfeed posts
     * 
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getNewsfeed($perPage = 10)
    {
        try {
            // Get posts from followed users + own posts
            $posts = Post::with(['user', 'images', 'comments', 'likes'])
                ->where(function($query) {
                    $query->where('visibility', 'public')
                        ->orWhere(function($q) {
                            $q->where('visibility', 'followers')
                              ->whereHas('user.followers', function($fq) {
                                  $fq->where('follower_id', auth()->id());
                              });
                        })
                        ->orWhere('user_id', auth()->id());
                })
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
            
            return $posts;
        } catch (Exception $e) {
            throw new Exception("Error fetching newsfeed: " . $e->getMessage());
        }
    }

    /**
     * Get feed for timeline (public posts)
     * 
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getFeed($perPage = 10)
    {
        try {
            $posts = Post::with(['user', 'images', 'comments', 'likes'])
                ->public()
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
            
            return $posts;
        } catch (Exception $e) {
            throw new Exception("Error fetching feed: " . $e->getMessage());
        }
    }
}

