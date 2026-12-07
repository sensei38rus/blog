@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="post-full">
        <div class="meta">
            {{ $post->published_at?->format('d.m.Y H:i') }}
            @if ($post->author)
                · {{ $post->author->name }}
            @endif
        </div>

        <h1>{{ $post->title }}</h1>

        @if ($post->excerpt)
            <p class="lead">{{ $post->excerpt }}</p>
        @endif

        <div class="post-body">
            {!! nl2br(e($post->body)) !!}
        </div>
    </article>

    <section class="comments-section">
        <h2>Комментарии ({{ $post->approvedComments->count() }})</h2>

        @forelse ($post->approvedComments as $comment)
            <div class="comment">
                <div class="comment-head">
                    <strong>{{ $comment->author_name }}</strong>
                    <span>{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                </div>
                <p>{!! nl2br(e($comment->body)) !!}</p>
            </div>
        @empty
            <p class="muted">Комментариев пока нет. Станьте первым.</p>
        @endforelse

        <div class="card" style="margin-top: 24px;">
            <h3 style="margin-top: 0;">Оставить комментарий</h3>
            <p class="muted">Комментарий будет опубликован после проверки модератором.</p>

            <form method="POST" action="{{ route('comments.store', $post) }}">
                @csrf

                <div class="form-grid">
                    <label>
                        Имя
                        <input type="text" name="author_name" value="{{ old('author_name') }}" required maxlength="100">
                    </label>

                    <label>
                        Email
                        <input type="email" name="author_email" value="{{ old('author_email') }}" required maxlength="255">
                    </label>
                </div>

                <label>
                    Комментарий
                    <textarea name="body" rows="5" required maxlength="3000">{{ old('body') }}</textarea>
                </label>

                <button type="submit" class="button">Отправить на модерацию</button>
            </form>
        </div>
    </section>
@endsection
