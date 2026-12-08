@extends('layouts.master')
@section('title', 'Инвентарь')
@section('content')
    <h1>Инвентарь: {{ $player->name }}</h1>

    <table>
        <tr><th>Предмет</th><th>Тип</th><th>Количество</th></tr>
        @forelse ($inventories as $row)
            <tr>
                <td>{{ $row->item->name }}</td>
                <td>{{ $row->item->type }}</td>
                <td>{{ $row->quantity }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Инвентарь пуст</td></tr>
        @endforelse
    </table>

    <h2>Журнал крафта</h2>
    <table>
        <tr><th>Когда</th><th>Рецепт</th><th>Результат</th></tr>
        @forelse ($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('d.m.Y H:i') }}</td>
                <td>{{ $log->recipe->name }}</td>
                <td>{{ $log->recipe->resultItem->name }} ×{{ $log->recipe->result_quantity }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Пока ничего не создано</td></tr>
        @endforelse
    </table>
@endsection
