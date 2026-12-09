@extends('layouts.master')
@section('title', 'Инвентарь')

@section('content')
    @php
        $typeClass = ['resource' => 'secondary', 'tool' => 'info', 'weapon' => 'danger', 'armor' => 'primary'];
    @endphp

    <h1 class="h4 mb-3">Инвентарь: {{ $player->name }}</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-header">Предметы</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Предмет</th>
                        <th style="width: 160px">Тип</th>
                        <th style="width: 140px">Количество</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inventories as $row)
                        <tr>
                            <td>{{ $row->item->name }}</td>
                            <td>
                                <span class="badge text-bg-{{ $typeClass[$row->item->type] ?? 'secondary' }}">
                                    {{ $row->item->type }}
                                </span>
                            </td>
                            <td class="fw-semibold">{{ $row->quantity }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Инвентарь пуст</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">Журнал крафта</div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 180px">Когда</th>
                        <th>Рецепт</th>
                        <th>Результат</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $log->created_at?->format('d.m.Y H:i') }}</td>
                            <td>{{ $log->recipe->name }}</td>
                            <td>
                                {{ $log->recipe->resultItem->name }}
                                <span class="text-muted">×{{ $log->recipe->result_quantity }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Пока ничего не создано</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
