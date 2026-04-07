@extends('main')

@section('content')
    <div class="container mt-4">
        <h2>Список клиентов</h2>

        <a href="{{ route('client.create') }}" class="btn btn-primary mb-3">Добавить клиента</a>

        @foreach($clients as $client)
            <div class="card mb-2 p-3">
                <div>
                    <a href="{{ route('client.show', $client->id) }}">
                        {{ $client->id }}. {{ $client->name }}
                    </a>
                </div>
                <div>Email: {{ $client->email }}</div>
                <div>Телефон: {{ $client->phone }}</div>

                @if($client->products->count())
                    <div class="mt-2">
                        <strong>Продукты:</strong>
                        <ul>
                            @foreach($client->products as $product)
                                <li>
                                    {{ $product->title }} - {{ $product->price }}$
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
        @endforeach
    </div>
@endsection
