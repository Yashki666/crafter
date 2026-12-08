@extends('layouts.master')
@section('title', 'Новый рецепт')
@section('content')
<h1>Новый рецепт</h1>
<form method="post" action="{{ route('recipes.store') }}">
    @csrf

    <div class="row">
        <label>Название<br>
            <input type="text" name="name" value="{{ old('name', $recipe->name) }}" size="50" required>
        </label>
        @error('name')<div class="bad">{{ $message }}</div>@enderror
    </div>

    <div class="row">
        <label>Что получится<br>
            <select name="result_item_id" required>
                <option value="">— выберите —</option>
                @foreach ($results as $item)
                <option value="{{ $item->id }}" @selected(old('result_item_id', $recipe->result_item_id) == $item->id)>
                    {{ $item->name }} ({{ $item->type }})
                </option>
                @endforeach
            </select>
        </label>
        @error('result_item_id')
        <div class="bad">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <label>Количество результата<br>
            <input type="number" name="result_quantity" min="1"
                value="{{ old('result_quantity', $recipe->result_quantity ?? 1) }}" required>
        </label>
        @error
        ('result_quantity')<div class="bad">{{ $message }}</div>
        @enderror
    </div>

    <h3>Ресурсы</h3>
    @error('ingredients')
    <div class="bad">{{ $message }}</div>
    @enderror
    @error('ingredients.*.id')
    <div class="bad">{{ $message }}</div>
    @enderror
    @error('ingredients.*.quantity')
    <div class="bad">{{ $message }}</div>
    @enderror

    @php
    $oldSelected = old('selected', $selected);
    $oldQty = old('quantities', $quantities);
    @endphp

    <table>
        <tr>
            <th>Вкл.</th>
            <th>Ресурс</th>
            <th>Количество</th>
        </tr>
        @foreach ($resources as $resource)
        <tr>
            <td>
                <input type="checkbox" name="selected[]" value="{{ $resource->id }}" @checked(in_array($resource->id, $oldSelected))>
            </td>
            <td>{{ $resource->name }}</td>
            <td>
                <input type="number" name="quantities[{{ $resource->id }}]" min="1" value="{{ $oldQty[$resource->id] ?? 1 }}">
            </td>
        </tr>
        @endforeach
    </table>

    <button class="btn btn-primary">Сохранить</button>
    <a class="btn" href="{{ route('recipes.index') }}">Отмена</a>
</form>
@endsection
