@extends('layouts.app')

@section('content')
    <h1>Оформление заказа</h1>

    @if($errors->any())
        <div class="error" style="margin-bottom: 15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <thead>
            <tr style="background: #D2F6E7;">
                <th style="padding: 8px; border: 1px solid #ccc;">Товар</th>
                <th style="padding: 8px; border: 1px solid #ccc;">Размер</th>
                <th style="padding: 8px; border: 1px solid #ccc;">Кол-во</th>
                <th style="padding: 8px; border: 1px solid #ccc;">Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $item)
                <tr>
                    <td style="padding: 8px; border: 1px solid #ccc;">{{ $item['name'] }}</td>
                    <td style="padding: 8px; border: 1px solid #ccc;">{{ $item['size'] }}</td>
                    <td style="padding: 8px; border: 1px solid #ccc;">{{ $item['quantity'] }}</td>
                    <td style="padding: 8px; border: 1px solid #ccc;">{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} ₽</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="text-align: right; margin-bottom: 20px;">Итого: {{ number_format($total, 2, ',', ' ') }} ₽</h3>

    <h3>Данные для доставки</h3>
    <form method="POST" action="{{ route('checkout.store') }}" style="max-width: 500px;">
        @csrf

        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">ФИО:</label>
            <input type="text" name="customer_name" required style="width: 100%; padding: 8px;" value="{{ old('customer_name', auth()->user()->name ?: auth()->user()->login) }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">Телефон:</label>
            <input type="text" name="phone" required style="width: 100%; padding: 8px;" placeholder="+7 (999) 123-45-67" value="{{ old('phone', auth()->user()->phone) }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label style="display: block; margin-bottom: 5px;">Адрес доставки:</label>
            <textarea name="address" required style="width: 100%; padding: 8px;" rows="3" placeholder="Город, улица, дом, квартира">{{ old('address', auth()->user()->address) }}</textarea>
        </div>

        <button type="submit" style="padding: 10px 20px; background: #70B2AF; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Подтвердить заказ
        </button>
    </form>
@endsection