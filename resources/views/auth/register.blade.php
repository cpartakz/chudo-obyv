@extends('layouts.app')

@section('content')
    <h2>Регистрация</h2>
    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    <form method="POST" action="/register">
        @csrf
        <p><input type="text" name="login" placeholder="Логин" value="{{ old('login') }}" required></p>
        <p><input type="password" name="password" placeholder="Пароль" required></p>
        <p><input type="password" name="password_confirmation" placeholder="Повторите пароль" required></p>
        <button type="submit">Зарегистрироваться</button>
    </form>
@endsection