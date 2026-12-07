<div class="admin-nav">
    <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
        Публикации
    </a>

    @if (auth()->user()->is_admin)
        <a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
            Комментарии
            @if ($pendingCommentsCount > 0)
                <span class="badge badge-pending">{{ $pendingCommentsCount }}</span>
            @endif
        </a>
    @endif

    <a href="{{ route('posts.index') }}">На сайт</a>
</div>
