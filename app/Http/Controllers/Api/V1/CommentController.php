<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreCommentRequest;
use App\Http\Requests\Api\V1\UpdateCommentRequest;
use App\Http\Resources\Api\V1\CommentResource;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Comment::query()
            ->with(['user', 'replies.user'])
            ->latest('id');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->integer('product_id'));
        }

        if ($request->boolean('only_roots')) {
            $query->whereNull('parent_id');
        }

        return CommentResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreCommentRequest $request): JsonResponse
    {
        $comment = Comment::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return (new CommentResource($comment->load(['user', 'product'])))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Comment $comment): CommentResource
    {
        return new CommentResource($comment->load(['user', 'product', 'replies.user']));
    }

    public function update(UpdateCommentRequest $request, Comment $comment): CommentResource|JsonResponse
    {
        $user = $request->user();
        if ($user->id !== $comment->user_id && ! $user->isStaffOrAdmin()) {
            return response()->json(['message' => 'Bạn chỉ có thể sửa bình luận của chính mình.'], 403);
        }

        $comment->update($request->validated());

        return new CommentResource($comment->fresh()->load('user'));
    }

    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        $user = $request->user();
        if ($user->id !== $comment->user_id && ! $user->isStaffOrAdmin()) {
            return response()->json(['message' => 'Bạn chỉ có thể xóa bình luận của chính mình.'], 403);
        }

        $comment->delete();

        return response()->json(['message' => 'Đã xóa bình luận.']);
    }
}
