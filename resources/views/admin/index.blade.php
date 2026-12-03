@extends('layouts.app')

@section('content')
    <h1>Админ-панель</h1>

    <!-- Управление статьями -->
    <h2>Все статьи</h2>
    @forelse($texts as $text)
        <div class="card" style="margin-bottom: 10px; padding: 10px; border: 1px solid #ccc;">
            <strong>{{ $text->heading }}</strong> (автор: {{ $text->user->login }})
            <form method="POST" action="/admin/text/{{ $text->id }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" style="color: red; cursor:pointer;">Удалить</button>
            </form>
        </div>
    @empty
        <p>Статей пока нет.</p>
    @endforelse

    <!-- Управление пользователями -->
    <h2 style="margin-top: 30px;">Пользователи</h2>
    @foreach($users as $user)
        <div class="card" style="margin-bottom: 10px; padding: 10px; border: 1px solid #ccc;">
            {{ $user->login }} (Сейчас: {{ $user->role->name }})
            <form method="POST" action="/admin/user/{{ $user->id }}/role" style="display:inline;">
                @csrf
                <select name="role_id">
                    @foreach(\App\Models\Role::all() as $role)
                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit">Сменить роль</button>
            </form>
        </div>
    @endforeach

    <!-- Все заказы обуви -->
    <h2 style="margin-top: 30px;">Все заказы обуви</h2>

    @php
        $statuses = [
            'new' => 'Новый',
            'processing' => 'В обработке',
            'shipped' => 'Отправлен',
            'completed' => 'Выполнен',
            'cancelled' => 'Отменён',
        ];
    @endphp

    @if($orders->isEmpty())
        <p>Пока нет ни одного заказа.</p>
    @else
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; margin-top: 10px; min-width: 1000px;">
                <thead>
                    <tr style="background: #D2F6E7;">
                        <th style="border: 1px solid #ccc; padding: 8px;">№</th>
                        <th style="border: 1px solid #ccc; padding: 8px;">Дата</th>
                        <th style="border: 1px solid #ccc; padding: 8px;">Покупатель</th>
                        <th style="border: 1px solid #ccc; padding: 8px;">Клиент</th>
                        <th style="border: 1px solid #ccc; padding: 8px;">Телефон</th>
                        <th style="border: 1px solid #ccc; padding: 8px;">Адрес доставки</th>
                        <th style="border: 1px solid #ccc; padding: 8px;">Состав заказа</th>
                        <th style="border: 1px solid #ccc; padding: 8px;">Сумма</th>
                        <th style="border: 1px solid #ccc; padding: 8px;">Статус</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td style="border: 1px solid #ccc; padding: 8px;">{{ $order->id }}</td>
                            <td style="border: 1px solid #ccc; padding: 8px;">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td style="border: 1px solid #ccc; padding: 8px;">
                                {{ $order->user->login ?? 'Гость' }}
                            </td>
                            <td style="border: 1px solid #ccc; padding: 8px;">{{ $order->customer_name }}</td>
                            <td style="border: 1px solid #ccc; padding: 8px;">{{ $order->phone ?: '—' }}</td>
                            <td style="border: 1px solid #ccc; padding: 8px;">{{ $order->address ?: '—' }}</td>
                            <td style="border: 1px solid #ccc; padding: 8px;">
                                @foreach($order->items as $item)
                                    {{ $item->productSize->product->name ?? 'Товар удалён' }}
                                    ({{ $item->productSize->size ?? '—' }}) x {{ $item->quantity }}<br>
                                @endforeach
                            </td>
                            <td style="border: 1px solid #ccc; padding: 8px;">{{ number_format($order->total, 2, ',', ' ') }} ₽</td>
                            <td style="border: 1px solid #ccc; padding: 8px;">
                                <form method="POST" action="/admin/order/{{ $order->id }}/status">
                                    @csrf
                                    <select name="status" style="padding: 4px;">
                                        @foreach($statuses as $value => $label)
                                            <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" style="padding: 4px 8px; cursor: pointer;">OK</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
