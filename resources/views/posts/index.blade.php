@extends('layouts.app')

@section('title', 'Публикации')

@section('content')
    <div class="post-grid">
        @forelse ($posts as $post)
            <article class="card post-card">
                <div class="meta">
                    {{ $post->published_at?->format('d.m.Y') }}
                    @if ($post->author)
                        · {{ $post->author->name }}
                    @endif
                </div>

                <h2>
                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                </h2>

                <p>{{ $post->excerpt ?: \Illuminate\Support\Str::limit($post->body, 170) }}</p>

                <a class="read-more" href="{{ route('posts.show', $post) }}">Читать →</a>
            </article>
        @empty
            <div class="empty-state">
                Пока нет опубликованных материалов.
            </div>
        @endforelse
    </div>

    {{ $posts->links('pagination.simple') }}
@endsection
