@extends('main')

@section('content')
    <div class="container mt-4">
        <h2>Клиент: {{ $client->name }}</h2>

        <div>Email: {{ $client->email }}</div>
        <div>Телефон: {{ $client->phone }}</div>

        <div class="mt-3">
            <a href="{{ route('client.edit', $client->id) }}" class="btn btn-success">Редактировать</a>

            <form action="{{ route('client.delete', $client->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Удалить</button>
            </form>

            <a href="{{ route('client.index') }}" class="btn btn-secondary">Назад к списку</a>
        </div>

        @if($client->products->count())
            <div class="mt-4">
                <h4>Продукты клиента</h4>
                <ul>
                    @foreach($client->products as $product)
                        <li>
                            <b>{{ $product->title }}</b> - {{ $product->price }}$
                            (Категория: {{ $product->category->title ?? '-' }},
                            Теги:
                            @foreach($product->tags as $tag)
                                {{ $tag->title }}@if(!$loop->last), @endif
                            @endforeach)
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection
