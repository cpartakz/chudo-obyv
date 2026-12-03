@extends('layouts.app')

@section('content')
    @php
        $statuses = [
            'new' => 'Новый',
            'processing' => 'В обработке',
            'shipped' => 'Отправлен',
            'completed' => 'Выполнен',
            'cancelled' => 'Отменён',
        ];
    @endphp

    <h1>Мои заказы</h1>
    <p style="margin-bottom: 20px;"><a href="{{ route('profile.show') }}">Личный профиль</a> · <a href="{{ route('catalog.index') }}">Перейти в каталог</a></p>

    @forelse($orders as $order)
        <div class="card" style="margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 8px; background: #D2F6E7;">
            <h3>Заказ №{{ $order->id }} от {{ $order->created_at->format('d.m.Y H:i') }}</h3>
            <p><strong>Статус:</strong> {{ $statuses[$order->status] ?? $order->status }}</p>
            <p><strong>Получатель:</strong> {{ $order->customer_name }}</p>
            <p><strong>Телефон:</strong> {{ $order->phone ?: '—' }}</p>
            <p><strong>Адрес доставки:</strong> {{ $order->address ?: '—' }}</p>
            <p><strong>Сумма:</strong> {{ number_format($order->total, 2, ',', ' ') }} ₽</p>

            <h4 style="margin-top: 10px;">Состав заказа:</h4>
            @if($order->items->isEmpty())
                <p>Позиции заказа не найдены.</p>
            @else
                <ul>
                    @foreach($order->items as $item)
                        @php($product = $item->productSize->product ?? null)
                        <li>
                            {{ $product->name ?? 'Товар удалён' }}
                            (Размер: {{ $item->productSize->size ?? '—' }}) —
                            {{ $item->quantity }} шт. по {{ number_format($item->price, 2, ',', ' ') }} ₽
                            = {{ number_format($item->price * $item->quantity, 2, ',', ' ') }} ₽
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @empty
        <p>У вас пока нет заказов. <a href="{{ route('catalog.index') }}">Перейти в каталог</a></p>
    @endforelse
@endsection
