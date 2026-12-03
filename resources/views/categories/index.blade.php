@extends('layouts.app')

@section('content')
    <h1>Все категории</h1>
    <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 20px;">
        @foreach($categories as $cat)
            <a href="/category/{{ $cat->id }}" style="padding: 20px; background: #eee; text-decoration: none; color: #333; border-radius: 5px; font-size: 18px; width: 150px; text-align: center;">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
@endsection