@extends('layouts.app')

@section('title', 'Редактирование публикации')

@section('content')
    @include('admin._nav')

    <div class="page-head">
        <h1>Редактирование</h1>
        <span class="badge badge-{{ $post->status->value }}">{{ $post->status->label() }}</span>
    </div>

    <div class="form-card">
        @include('admin.posts._form', ['post' => $post])
    </div>
@endsection
