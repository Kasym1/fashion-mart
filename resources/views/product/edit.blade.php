@extends('main')
@section('content')
    <div class="container mt-4">
        <h2>Редактировать продукт</h2>

        <form action="{{ route('product.update', $product->id) }}" method="post">
            @csrf
            @method('patch')

            <div class="mb-3">
                <label>Название</label>
                <input type="text" name="title" class="form-control" value="{{ $product->title }}">
                @error('title')<p class="text-danger">{{ $message }}</p>@enderror
            </div>

            <div class="mb-3">
                <label>Цена</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}">
                @error('price')<p class="text-danger">{{ $message }}</p>@enderror
            </div>

            <div class="mb-3">
                <label>Клиент</label>
                <select name="client_id" class="form-control">
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected($client->id == $product->client_id)>{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Категория</label>
                <select name="category_id" class="form-control">
                    <option value="">Без категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($category->id == $product->category_id)>{{ $category->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Теги</label>
                <select name="tags[]" class="form-control" multiple>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" @selected($product->tags->contains($tag->id))>{{ $tag->title }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    </div>
@endsection
