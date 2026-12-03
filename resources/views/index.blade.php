@extends('layouts.app')

@section('content')
    @if(isset($category))
        <h1>Категория: {{ $category->name }}</h1>
    @else
        <h1>Все новости</h1>
    @endif

    @forelse($texts as $text)
        <div class="card">
            <h2>{{ $text->heading }}</h2>
            
            <p><strong>Категория:</strong> {{ $text->category->name }}</p>
            <p><strong>Автор:</strong> {{ $text->user->login }}</p>
            
            <p>{{ Str::limit($text->text, 150) }}</p>
        </div>
    @empty
        <p>Пока нет статей. Зайдите как журналист, чтобы добавить первую!</p>
    @endforelse

    <div style="margin-top: 20px;">
        {{ $texts->links() }} <!-- Кнопки пагинации -->
    </div>
@endsection