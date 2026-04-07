@extends('main')
@section('content')
    <div class="container mt-4">
        <h2>Список продуктов</h2>
        <a href="{{ route('product.create') }}" class="btn btn-primary mb-3">Добавить продукт</a>

        @foreach($products as $product)
            <div class="card mb-2 p-3">
                <div><strong>{{ $product->title }}</strong> - {{ $product->price }}$</div>
                <div>Клиент: {{ $product->client->name ?? '-' }}</div>
                <div>Категория: {{ $product->category->title ?? '-' }}</div>
                <div>Теги:
                    @foreach($product->tags as $tag)
                        {{ $tag->title }}@if(!$loop->last), @endif
                    @endforeach
                </div>

                <div class="mt-2">
                    <a href="{{ route('product.edit', $product->id) }}" class="btn btn-warning btn-sm">Редактировать</a>
                    <form action="{{ route('product.destroy', $product->id) }}" method="post" style="display:inline-block">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Вы уверены?')">Удалить</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
