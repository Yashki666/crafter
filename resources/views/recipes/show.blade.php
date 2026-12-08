@extends('layouts.master')
@section('title', $recipe->name)
@section('content')
<h1>{{ $recipe->name }}</h1>
<p>Получится: <strong>{{ $recipe->resultItem->name }}</strong>×{{ $recipe->result_quantity }} <em>({{ $recipe->resultItem->type }})</em></p>

<table>
    <tr>
        <th>Ресурс</th>
        <th>Нужно</th>
        <th>У игрока {{ $player->name }}</th>
    </tr>
    @foreach ($recipe->ingredients as $item)
    @php
    $need = (int) $item->pivot->quantity;
    $has = (int) ($have[$item->id] ?? 0);
    @endphp
    <tr>
        <td>{{ $item->name }}</td>
        <td>{{ $need }}</td>
        <td class="{{ $has >= $need ? 'good' : 'bad' }}">{{ $has }}</td>
    </tr>
    @endforeach
</table>

<form class="inline" method="post" action="{{ route('craft.store') }}">
    @csrf
    <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">
    <button class="btn btn-primary">Скрафтить</button>
</form>
<a class="btn" href="{{ route('recipes.edit', $recipe) }}">Редактировать</a>
<form class="inline" method="post" action="{{ route('recipes.destroy', $recipe) }}" onsubmit="return confirm('Удалить рецепт?')">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger">Удалить</button>
</form>
@endsection
