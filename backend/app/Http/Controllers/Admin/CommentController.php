<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $showTrashed = $request->boolean('trashed');
        $query = $showTrashed
            ? Comment::onlyTrashed()->with(['user', 'product'])->latest('deleted_at')
            : Comment::query()->with(['user', 'product'])->latest('id');

        return view('admin.comments.index', [
            'comments' => $query->paginate(15)->withQueryString(),
            'showTrashed' => $showTrashed,
            'trashedCount' => Comment::onlyTrashed()->count(),
        ]);
    }

    public function toggleStatus(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => ! $comment->status]);

        return back()->with('success', $comment->status ? 'Đã hiện bình luận.' : 'Đã ẩn bình luận.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Đã chuyển bình luận vào thùng rác.');
    }

    public function restore(int $id): RedirectResponse
    {
        Comment::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Đã khôi phục bình luận.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Comment::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'Đã xóa vĩnh viễn bình luận.');
    }
}
