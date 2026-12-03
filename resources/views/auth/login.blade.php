@extends('layouts.app')

@section('content')
    <h2>Вход</h2>
    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="/login">
        @csrf
        <p><input type="text" name="login" placeholder="Логин" required></p>
        <p><input type="password" name="password" placeholder="Пароль" required></p>
        <button type="submit">Войти</button>
    </form>
@endsection