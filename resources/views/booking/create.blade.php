@extends('layouts.app')

@section('content')
    <h1>Бронирование столика №{{ $table->number }}</h1>
    <form method="POST" action="/booking" style="margin-top: 20px; max-width: 400px;">
        @csrf
        <input type="hidden" name="table_id" value="{{ $table->id }}">
        <div style="margin-bottom: 15px;">
            <label>Дата:</label><br>
            <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}" style="width: 100%; padding: 8px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Время:</label><br>
            <input type="time" name="booking_time" required style="width: 100%; padding: 8px;">
        </div>
        <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px;">Забронировать</button>
    </form>
@endsection