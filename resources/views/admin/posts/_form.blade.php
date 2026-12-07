@php
    $isPublished = $post?->isPublished() ?? false;
@endphp

<form method="POST" action="{{ $post ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
    @csrf
    @if ($post)
        @method('PUT')
    @endif

    <label>
        Заголовок
        <input type="text" name="title" value="{{ old('title', $post?->title) }}" required maxlength="255">
    </label>

    <label>
        Краткое описание
        <textarea name="excerpt" rows="2" maxlength="500">{{ old('excerpt', $post?->excerpt) }}</textarea>
    </label>

    <label>
        Текст публикации
        <textarea name="body" rows="12" required>{{ old('body', $post?->body) }}</textarea>
    </label>

    <label>
        Дата отложенной публикации
        <input
            type="datetime-local"
            name="published_at"
            value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}"
        >
    </label>
    <p class="hint">
        Заполните дату и нажмите «Запланировать», чтобы материал опубликовался автоматически в указанное время.
    </p>

    <div class="actions">
        <button type="submit" name="action" value="save" class="button button-secondary">Сохранить</button>

        @unless ($isPublished)
            <button type="submit" name="action" value="publish" class="button">Опубликовать сейчас</button>
        @endunless

        <button type="submit" name="action" value="schedule" class="button button-outline">Запланировать</button>

        @if ($isPublished)
            <button type="submit" name="action" value="unpublish" class="button button-danger">Снять с публикации</button>
        @endif
    </div>
</form>
