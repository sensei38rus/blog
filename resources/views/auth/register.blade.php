@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <div class="card auth-card">
        <h1 style="margin-top: 0;">Регистрация</h1>
        <p class="muted">Создайте аккаунт, чтобы публиковать материалы и комментировать от своего имени.</p>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <label>
                Имя
                <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            </label>

            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            </label>

            <label>
                Пароль
                <input type="password" name="password" required autocomplete="new-password">
            </label>

            <label>
                Повторите пароль
                <input type="password" name="password_confirmation" required autocomplete="new-password">
            </label>

            <button type="submit" class="button" style="width: 100%;">Создать аккаунт</button>
        </form>

        <p class="muted" style="margin-bottom: 0;">
            Уже есть аккаунт? <a href="{{ route('login') }}">Войдите</a>.
        </p>
    </div>
@endsection
