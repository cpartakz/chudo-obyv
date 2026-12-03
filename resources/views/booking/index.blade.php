@extends('layouts.app')

@section('content')
    <h1>Выберите столик</h1>
    <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 20px;">
        @forelse($tables as $table)
            <div class="card" style="width: 200px; padding: 20px; border: 1px solid #ccc; border-radius: 8px; text-align: center;">
                <h3>Столик №{{ $table->number }}</h3>
                <p>Мест: <strong>{{ $table->seats }}</strong></p>
                <p style="color: #666;">{{ $table->location }}</p>
                <a href="/booking/create/{{ $table->id }}" style="display: inline-block; padding: 8px 15px; background: #333; color: white; text-decoration: none; border-radius: 5px;">Забронировать</a>
            </div>
        @empty
            <p>Пока нет доступных столиков.</p>
        @endforelse
    </div>
@endsection