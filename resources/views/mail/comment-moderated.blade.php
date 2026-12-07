Здравствуйте, {{ $comment->author_name }}!

@if ($approved)
Ваш комментарий к статье «{{ $comment->post->title }}» одобрен и опубликован.
@else
Ваш комментарий к статье «{{ $comment->post->title }}» отклонён модератором.
@endif

— Блог
