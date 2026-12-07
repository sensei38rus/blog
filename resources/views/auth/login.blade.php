@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <div class="card auth-card">
        <h1 style="margin-top: 0;">Вход</h1>
        <p class="muted">Войдите, чтобы управлять публикациями и модерировать комментарии.</p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            </label>

            <label>
                Пароль
                <input type="password" name="password" required autocomplete="current-password">
            </label>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1">
                Запомнить меня
            </label>

            <button type="submit" class="button" style="width: 100%;">Войти</button>
        </form>

        <p class="muted" style="margin-bottom: 0;">
            Нет аккаунта? <a href="{{ route('register') }}">Зарегистрируйтесь</a>.
        </p>
    </div>
@endsection
