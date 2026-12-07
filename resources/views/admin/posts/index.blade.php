@extends('layouts.app')

@section('title', 'Управление публикациями')

@section('content')
    @include('admin._nav')

    <div class="page-head">
        <h1>Публикации</h1>
        @can('create', App\Models\Post::class)
            <a href="{{ route('admin.posts.create') }}" class="button">Новая публикация</a>
        @endcan
    </div>

    @if ($posts->isEmpty())
        <div class="empty-state">
            У вас пока нет публикаций. <a href="{{ route('admin.posts.create') }}">Создайте первую</a>.
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Публикация</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Автор</th>
                        <th>Комментарии</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td>
                                <a href="{{ route('posts.show', $post) }}"><strong>{{ $post->title }}</strong></a>
                                <div class="muted">{{ $post->slug }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $post->status->value }}">{{ $post->status->label() }}</span>
                            </td>
                            <td>
                                @if ($post->published_at)
                                    {{ $post->published_at->format('d.m.Y H:i') }}
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                            <td>{{ $post->author?->name ?? '—' }}</td>
                            <td>
                                {{ $post->comments_count }}
                                @if ($post->pending_comments_count > 0)
                                    <span class="badge badge-pending">{{ $post->pending_comments_count }} новых</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    @can('update', $post)
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="button button-small button-secondary">Изменить</a>
                                    @endcan

                                    @can('publish', $post)
                                        @if ($post->isPublished())
                                            <form method="POST" action="{{ route('admin.posts.unpublish', $post) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="button button-small button-outline">Снять</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.posts.publish', $post) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="button button-small">Опубликовать</button>
                                            </form>
                                        @endif
                                    @endcan

                                    @can('delete', $post)
                                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Удалить публикацию вместе с комментариями?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button button-small button-danger">Удалить</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $posts->links('pagination.simple') }}
    @endif
@endsection
