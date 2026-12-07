<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $status = CommentStatus::tryFrom((string) $request->query('status'));

        $comments = Comment::query()
            ->with(['post', 'moderator'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Comment::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.comments.index', [
            'comments' => $comments,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function approve(Request $request, Comment $comment): RedirectResponse
    {
        $comment->approve($request->user());

        return back()->with('status', 'Комментарий одобрен.');
    }

    public function reject(Request $request, Comment $comment): RedirectResponse
    {
        $comment->reject($request->user());

        return back()->with('status', 'Комментарий отклонён.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('status', 'Комментарий удалён.');
    }
}
