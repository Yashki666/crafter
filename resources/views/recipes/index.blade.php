@extends('layouts.master')
@section('title', 'Рецепты')

@section('content')
@php
$typeClass = ['resource' => 'secondary', 'tool' => 'info', 'weapon' => 'danger', 'armor' => 'primary'];
@endphp

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h1 class="h5 mb-0">Рецепты <span class="badge text-bg-secondary">{{ $recipes->count() }}</span></h1>
        <a href="{{ route('recipes.create') }}" class="btn btn-primary btn-sm">+ Создать рецепт</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Название</th>
                    <th>Что получится</th>
                    <th>Нужно ресурсов</th>
                    <th class="text-end">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recipes as $recipe)
                <tr>
                    <td class="fw-semibold">{{ $recipe->name }}</td>
                    <td>
                        {{ $recipe->resultItem->name }}
                        <span class="badge text-bg-{{ $typeClass[$recipe->resultItem->type] ?? 'secondary' }}">
                            {{ $recipe->resultItem->type }}
                        </span>
                        <span class="text-muted">×{{ $recipe->result_quantity }}</span>
                    </td>
                    <td>
                        @foreach ($recipe->ingredients as $item)
                        <span class="badge text-bg-light border text-dark">
                            {{ $item->name }} ×{{ $item->pivot->quantity }}
                        </span>
                        @endforeach
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1 justify-content-end">
                            <a href="{{ route('recipes.show', $recipe) }}"
                                class="btn btn-outline-secondary btn-sm">Просмотр</a>
                            <a href="{{ route('recipes.edit', $recipe) }}"
                                class="btn btn-outline-primary btn-sm">Редактировать</a>

                            <form method="POST" action="{{ route('craft.store') }}">
                                @csrf
                                <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">
                                <button class="btn btn-success btn-sm">Скрафтить</button>
                            </form>

                            <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                                onsubmit="return confirm('Удалить рецепт?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Рецептов пока нет</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
