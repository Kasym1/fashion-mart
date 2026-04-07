<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::with(['products.category', 'products.tags'])->get();
        return view('client.index', compact('clients'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('client.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        // @review: Валидация лучше выносить в отдельный класс request
        // @review: Используйте массив ['required', 'string', 'max:255'] он удобнее чем строка.
        //          Если будете работать с более сложней валидацией
        // @review: Почему можно добавить 2 одинаковые почты, исправьте.
        // @review: Номер телефона это только цифры
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $client = Client::create($data);

        return redirect()->route('client.index')->with('success', 'Клиент успешно добавлен');
    }

    public function show(Client $client)
    {
        $client->load(['products.category', 'products.tags']);
        return view('client.show', compact('client'));
    }

    public function edit(Client $client)
    {
        // @review: Тут не нужны категории и теги
        $categories = Category::all();
        $tags = Tag::all();
        return view('client.edit', compact('client', 'categories', 'tags'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $client->update($data);

        return redirect()->route('client.show', $client->id)->with('success', 'Клиент успешно обновлен');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('client.index')->with('success', 'Клиент успешно удален');
    }
}
