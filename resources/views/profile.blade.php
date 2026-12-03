@extends('layouts.app')

@section('content')
    <h1>Личный профиль</h1>

    <div class="card" style="max-width: 700px;">
        <p><strong>Логин:</strong> {{ $user->login }}</p>
        <p><strong>Роль:</strong> {{ $user->role->name }}</p>
        <p><strong>Заказов оформлено:</strong> {{ $ordersCount }}</p>
        <p><a href="{{ route('my.orders') }}">Перейти к моим заказам</a></p>
    </div>

    @if($errors->any())
        <div class="error" style="margin-bottom: 15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <h2 style="margin-top: 25px;">Личные данные</h2>
    <form method="POST" action="{{ route('profile.update') }}" style="max-width: 600px;">
        @csrf
        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">Логин:</label>
            <input type="text" name="login" value="{{ old('login', $user->login) }}" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">ФИО:</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" style="width: 100%; padding: 8px;" placeholder="Иванов Иван Иванович">
        </div>
        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">E-mail:</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" style="width: 100%; padding: 8px;" placeholder="example@mail.ru">
        </div>
        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">Телефон:</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" style="width: 100%; padding: 8px;" placeholder="+7 (999) 123-45-67">
        </div>
        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">Адрес доставки:</label>
            <textarea name="address" rows="3" style="width: 100%; padding: 8px;" placeholder="Город, улица, дом, квартира">{{ old('address', $user->address) }}</textarea>
        </div>
        <button type="submit" style="padding: 10px 20px; background: #70B2AF; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Сохранить данные
        </button>
    </form>

    <h2 style="margin-top: 30px;">Смена пароля</h2>
    <form method="POST" action="{{ route('profile.password') }}" style="max-width: 600px;">
        @csrf
        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">Текущий пароль:</label>
            <input type="password" name="current_password" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">Новый пароль:</label>
            <input type="password" name="password" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">Повторите новый пароль:</label>
            <input type="password" name="password_confirmation" required style="width: 100%; padding: 8px;">
        </div>
        <button type="submit" style="padding: 10px 20px; background: #70B2AF; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Изменить пароль
        </button>
    </form>
@endsection
