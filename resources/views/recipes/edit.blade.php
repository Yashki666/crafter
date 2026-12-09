@extends('layouts.master')
@section('title', 'Редактирование рецепта')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h1 class="h5 mb-0">Редактирование: {{ $recipe->name }}</h1>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('recipes.update', $recipe) }}">
            @method('PUT')
            @csrf

            @php
            $oldSelected = old('selected', $selected);
            $oldQty = old('quantities', $quantities);
            @endphp

            <div class="mb-3">
                <label for="name" class="form-label">Название</label>
                <input type="text" name="name" id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $recipe->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="result_item_id" class="form-label">Что получится</label>
                    <select name="result_item_id" id="result_item_id"
                        class="form-select @error('result_item_id') is-invalid @enderror" required>
                        <option value="">— выберите —</option>
                        @foreach ($results as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('result_item_id', $recipe->result_item_id) == $item->id)>
                            {{ $item->name }} ({{ $item->type }})
                        </option>
                        @endforeach
                    </select>
                    @error('result_item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="result_quantity" class="form-label">Количество результата</label>
                    <input type="number" name="result_quantity" id="result_quantity" min="1"
                        class="form-control @error('result_quantity') is-invalid @enderror"
                        value="{{ old('result_quantity', $recipe->result_quantity ?? 1) }}" required>
                    @error('result_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <h2 class="h6 mt-3">Ресурсы</h2>

            @error('ingredients')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
            @error('ingredients.*.id')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
            @error('ingredients.*.quantity')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror

            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px">Вкл.</th>
                            <th>Ресурс</th>
                            <th style="width: 160px">Количество</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($resources as $resource)
                        <tr>
                            <td>
                                <input type="checkbox" name="selected[]" value="{{ $resource->id }}"
                                    class="form-check-input"
                                    @checked(in_array($resource->id, $oldSelected))>
                            </td>
                            <td>{{ $resource->name }}</td>
                            <td>
                                <input type="number" name="quantities[{{ $resource->id }}]" min="1"
                                    class="form-control form-control-sm"
                                    value="{{ $oldQty[$resource->id] ?? 1 }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button class="btn btn-primary">Обновить</button>
                <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-outline-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
@endsection
