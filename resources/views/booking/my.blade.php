@extends('layouts.app')

@section('content')
    <h1>Мои брони</h1>
    @forelse($bookings as $booking)
        <div class="card" style="margin-bottom: 15px; padding: 15px; border: 1px solid #ccc; border-radius: 8px;">
            <h3>Столик №{{ $booking->table->number }}</h3>
            <p>Дата: {{ $booking->booking_date }} в {{ $booking->booking_time }}</p>
            <p>Статус: <span style="color: {{ $booking->status == 'active' ? 'green' : 'red' }}">{{ $booking->status == 'active' ? 'Активна' : 'Отменена' }}</span></p>
            @if($booking->status == 'active')
                <form method="POST" action="/booking/cancel/{{ $booking->id }}">
                    @csrf
                    <button type="submit" style="color: red; background: none; border: 1px solid red; padding: 5px 10px;">Отменить</button>
                </form>
            @endif
        </div>
    @empty
        <p>У вас пока нет броней. <a href="/booking">Забронировать столик</a></p>
    @endforelse
@endsection