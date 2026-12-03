@extends('layouts.app')

@section('content')
    <h1>Написать статью</h1>
    <form method="POST" action="/journalist">
        @csrf
        <p>
            <label>Заголовок:</label><br>
            <input type="text" name="heading" style="width: 100%;" required>
        </p>
        <p>
            <label>Категория:</label><br>
            <select name="category_id" required>
                <option value="">Выберите категорию</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </p>
        <p>
            <label>Текст статьи:</label><br>
            <textarea name="text" rows="10" style="width: 100%;" required></textarea>
        </p>
        <button type="submit">Опубликовать</button>
    </form>
@endsection