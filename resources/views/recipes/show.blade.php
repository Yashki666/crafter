@extends('layouts.master')
@section('title', $recipe->name)

@section('content')
    @php
        $typeClass = ['resource' => 'secondary', 'tool' => 'info', 'weapon' => 'danger', 'armor' => 'primary'];
    @endphp

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h1 class="h5 mb-0">{{ $recipe->name }}</h1>
            <a href="{{ route('recipes.index') }}" class="btn btn-outline-secondary btn-sm">← К списку</a>
        </div>

        <div class="card-body">
            <p class="mb-3">
                Получится: <strong>{{ $recipe->resultItem->name }}</strong>
                <span class="badge text-bg-{{ $typeClass[$recipe->resultItem->type] ?? 'secondary' }}">
                    {{ $recipe->resultItem->type }}
                </span>
                <span class="text-muted">×{{ $recipe->result_quantity }}</span>
            </p>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Ресурс</th>
                            <th style="width: 120px">Нужно</th>
                            <th style="width: 220px">У игрока {{ $player->name }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recipe->ingredients as $item)
                            @php
                                $need = (int) $item->pivot->quantity;
                                $has = (int) ($have[$item->id] ?? 0);
                            @endphp
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $need }}</td>
                                <td class="{{ $has >= $need ? 'text-success' : 'text-danger fw-semibold' }}">
                                    {{ $has }}
                                    @if ($has < $need)
                                        <span class="badge text-bg-danger ms-1">не хватает {{ $need - $has }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <form method="POST" action="{{ route('craft.store') }}">
                    @csrf
                    <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">
                    <button class="btn btn-success">Скрафтить</button>
                </form>

                <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-outline-primary">Редактировать</a>

                <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                      onsubmit="return confirm('Удалить рецепт?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger">Удалить</button>
                </form>
            </div>
        </div>
    </div>
@endsection
