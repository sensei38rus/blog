@extends('layouts.app')

@section('title', 'Новая публикация')

@section('content')
    @include('admin._nav')

    <div class="page-head">
        <h1>Новая публикация</h1>
    </div>

    <div class="form-card">
        @include('admin.posts._form', ['post' => null])
    </div>
@endsection
