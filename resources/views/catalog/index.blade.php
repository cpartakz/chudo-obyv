@extends('layouts.app')

@section('content')
    <h1>Каталог обуви</h1>
    
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
        @forelse($products as $product)
            @php
                $isLowStock = $product->totalQuantity() <= 3;
                $bgColor = $isLowStock ? '#FF8080' : '#FFFFFF';
            @endphp
            <div class="card" style="width: 250px; padding: 15px; background: {{ $bgColor }}; border: 1px solid #ccc; border-radius: 8px;">
                <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 100%; height: 150px; object-fit: contain; background: white;">
                <h3>{{ $product->name }}</h3>
                <p><strong>Цена:</strong> {{ number_format($product->price, 2, ',', ' ') }} ₽</p>
                
                <form method="POST" action="{{ route('cart.add') }}">
                    @csrf
                    <select name="product_size_id" required style="width: 100%; margin-bottom: 5px;">
                        <option value="">Выберите размер</option>
                        @foreach($product->sizes as $size)
                            @if($size->quantity > 0)
                                <option value="{{ $size->id }}">{{ $size->size }} ({{ $size->quantity }} шт.)</option>
                            @endif
                        @endforeach
                    </select>
                    <input type="number" name="quantity" value="1" min="1" style="width: 60px;">
                    <button type="submit" style="background: #70B2AF; color: white; padding: 5px 10px; border: none; border-radius: 3px;">В корзину</button>
                </form>
            </div>
        @empty
            <p>Товаров пока нет.</p>
        @endforelse
    </div>
@endsection