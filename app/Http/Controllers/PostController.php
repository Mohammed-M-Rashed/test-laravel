<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Services\PostService;
use App\Traits\ApiResponse;

class PostController extends Controller
{
    use ApiResponse;

    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index()
    {
        $posts = $this->postService->getAllPosts();
        // Load user relationship for the resource
        $posts->load('user');
        return $this->successResponse(PostResource::collection($posts), 'Posts retrieved successfully');
    }

    public function store(StorePostRequest $request)
    {
        $post = $this->postService->createPost($request->validated());
        $post->load('user');
        return $this->successResponse(new PostResource($post), 'Post created successfully', 201);
    }

    public function show($id)
    {
        $post = $this->postService->getPostById($id);
        $post->load('user');
        return $this->successResponse(new PostResource($post), 'Post retrieved successfully');
    }

    public function update(UpdatePostRequest $request, $id)
    {
        $post = $this->postService->updatePost($id, $request->validated());
        $post->load('user');
        return $this->successResponse(new PostResource($post), 'Post updated successfully');
    }

    public function destroy($id)
    {
        $this->postService->deletePost($id);
        return $this->successResponse(null, 'Post deleted successfully');
    }
}
