@extends('layouts.master')
@section('title', 'Рецепты')
@section('content')
<h1>Рецепты ({{ $recipes->count() }})</h1>
<p><a class="btn btn-primary" href="{{ route('recipes.create') }}">+ Создать рецепт</a></p>

<table>
    <tr>
        <th>Название</th>
        <th>Что получится</th>
        <th>Нужно ресурсов</th>
        <th>Действия</th>
    </tr>
    @foreach ($recipes as $recipe)
    <tr>
        <td>{{ $recipe->name }}</td>
        <td>{{ $recipe->resultItem->name }} ×{{ $recipe->result_quantity }}</td>
        <td>{{ $recipe->ingredients->map(fn ($i) => $i->name.' ×'.$i->pivot->quantity)->implode(', ') }}</td>
        <td>
            <a class="btn" href="{{ route('recipes.show', $recipe) }}">Просмотр</a>
            <a class="btn" href="{{ route('recipes.edit', $recipe) }}">Редактировать</a>
            <form class="inline" method="post" action="{{ route('craft.store') }}">
                @csrf
                <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">
                <button class="btn btn-primary">Скрафтить</button>
            </form>
            <form class="inline" method="post" action="{{ route('recipes.destroy', $recipe) }}" onsubmit="return confirm('Удалить рецепт?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Удалить</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
