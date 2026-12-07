@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    @include('admin._nav')

    @php
        $total = $counts->sum();
    @endphp

    <div class="page-head">
        <h1>Модерация комментариев</h1>
        <span class="badge badge-info">{{ $total }} всего</span>
    </div>

    <div class="admin-nav" style="margin-bottom: 18px;">
        <a href="{{ route('admin.comments.index') }}" class="{{ $status === null ? 'active' : '' }}">
            Все ({{ $total }})
        </a>

        @foreach (\App\Enums\CommentStatus::cases() as $case)
            <a
                href="{{ route('admin.comments.index', ['status' => $case->value]) }}"
                class="{{ $status === $case ? 'active' : '' }}"
            >
                {{ $case->label() }} ({{ $counts[$case->value] ?? 0 }})
            </a>
        @endforeach
    </div>

    @if ($comments->isEmpty())
        <div class="empty-state">Комментариев в этой категории нет.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Автор</th>
                        <th>Комментарий</th>
                        <th>Публикация</th>
                        <th>Статус</th>
                        <th>Модерация</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($comments as $comment)
                        <tr>
                            <td>
                                <strong>{{ $comment->author_name }}</strong>
                                <div class="muted">{{ $comment->author_email }}</div>
                                <div class="muted">{{ $comment->created_at->format('d.m.Y H:i') }}</div>
                            </td>
                            <td style="max-width: 340px;">
                                {{ \Illuminate\Support\Str::limit($comment->body, 220) }}
                            </td>
                            <td>
                                <a href="{{ route('posts.show', $comment->post) }}">
                                    {{ \Illuminate\Support\Str::limit($comment->post->title, 60) }}
                                </a>
                            </td>
                            <td>
                                <span class="badge badge-{{ $comment->status->value }}">{{ $comment->status->label() }}</span>
                            </td>
                            <td>
                                @if ($comment->moderated_at)
                                    {{ $comment->moderated_at->format('d.m.Y H:i') }}
                                    <div class="muted">{{ $comment->moderator?->name ?? '—' }}</div>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    @if ($comment->status !== \App\Enums\CommentStatus::Approved)
                                        <form method="POST" action="{{ route('admin.comments.approve', $comment) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="button button-small">Одобрить</button>
                                        </form>
                                    @endif

                                    @if ($comment->status !== \App\Enums\CommentStatus::Rejected)
                                        <form method="POST" action="{{ route('admin.comments.reject', $comment) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="button button-small button-outline">Отклонить</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Удалить комментарий?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-small button-danger">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $comments->links('pagination.simple') }}
    @endif
@endsection
