@extends('layouts.app')

@section('content')
    <h1>Корзина</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(empty($cart))
        <p>Корзина пуста. <a href="/catalog">Перейти в каталог</a></p>
    @else
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background: #D2F6E7;">
                    <th style="padding: 10px; border: 1px solid #ccc;">Товар</th>
                    <th style="padding: 10px; border: 1px solid #ccc;">Размер</th>
                    <th style="padding: 10px; border: 1px solid #ccc;">Цена</th>
                    <th style="padding: 10px; border: 1px solid #ccc;">Кол-во</th>
                    <th style="padding: 10px; border: 1px solid #ccc;">Сумма</th>
                    <th style="padding: 10px; border: 1px solid #ccc;">Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                    <tr>
                        <td style="padding: 10px; border: 1px solid #ccc;">{{ $item['name'] }}</td>
                        <td style="padding: 10px; border: 1px solid #ccc;">{{ $item['size'] }}</td>
                        <td style="padding: 10px; border: 1px solid #ccc;">{{ number_format($item['price'], 2, ',', ' ') }} ₽</td>
                        <td style="padding: 10px; border: 1px solid #ccc;">{{ $item['quantity'] }}</td>
                        <td style="padding: 10px; border: 1px solid #ccc;">{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} ₽</td>
                        <td style="padding: 10px; border: 1px solid #ccc;">
                            <a href="{{ route('cart.remove', $id) }}" style="color: red;">Удалить</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h3 style="margin-top: 20px; text-align: right;">Итого: {{ number_format($total, 2, ',', ' ') }} ₽</h3>

        <!-- Кнопка оформления заказа -->
        <div style="text-align: right; margin-top: 20px;">
            <a href="{{ route('checkout') }}" style="display: inline-block; padding: 10px 20px; background: #70B2AF; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">
                Оформить заказ
            </a>
        </div>
    @endif
@endsection