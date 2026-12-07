<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CommentStatus;
use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $posts = Post::query()
            ->with('author')
            ->withCount([
                'comments',
                'comments as pending_comments_count' => fn (Builder $query) => $query
                    ->where('status', CommentStatus::Pending),
            ])
            ->when(
                ! $request->user()->is_admin,
                fn (Builder $query) => $query->where('user_id', $request->user()->getKey()),
            )
            ->latest()
            ->paginate(10);

        return view('admin.posts.index', ['posts' => $posts]);
    }

    public function create(): View
    {
        Gate::authorize('create', Post::class);

        return view('admin.posts.create');
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $post = $request->user()->posts()->create([
            ...$request->safe()->only(['title', 'excerpt', 'body']),
            'status' => PostStatus::Draft,
        ]);

        $this->performAction($post, $request);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Публикация создана.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('admin.posts.edit', ['post' => $post]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $post->update($request->safe()->only(['title', 'excerpt', 'body']));

        $this->performAction($post, $request);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Публикация обновлена.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Публикация удалена.');
    }

    public function publish(Post $post): RedirectResponse
    {
        Gate::authorize('publish', $post);

        $post->publish();

        return back()->with('status', 'Публикация опубликована.');
    }

    public function unpublish(Post $post): RedirectResponse
    {
        Gate::authorize('publish', $post);

        $post->unpublish();

        return back()->with('status', 'Публикация снята с публикации.');
    }

    private function performAction(Post $post, StorePostRequest|UpdatePostRequest $request): void
    {
        match ($request->validated('action')) {
            'publish' => $post->publish(),
            'unpublish' => $post->unpublish(),
            'schedule' => $post->schedule(Carbon::parse($request->validated('published_at'))),
            default => null,
        };
    }
}
