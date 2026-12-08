@php
    $players = \App\Models\User::orderBy('name')->get();
    $currentPlayerId = (int) session('player_id', $players->first()?->id ?? 0);
@endphp
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Крафтер')</title>
    <style>
        body{font-family:system-ui,sans-serif;margin:0;background:#f6f7f9;color:#1f2933}
        header{background:#1f2933;color:#fff;padding:12px 20px;display:flex;gap:16px;align-items:center;flex-wrap:wrap}
        header a{color:#9fd3ff;text-decoration:none;margin-right:12px}
        main{max-width:1040px;margin:24px auto;padding:0 16px}
        table{width:100%;border-collapse:collapse;background:#fff;margin-bottom:20px}
        th,td{border:1px solid #dfe3e8;padding:8px;text-align:left;font-size:14px}
        .btn{display:inline-block;padding:6px 12px;border:1px solid #cbd2d9;border-radius:6px;background:#fff;cursor:pointer;font-size:14px;text-decoration:none;color:#1f2933}
        .btn-primary{background:#2563eb;color:#fff;border-color:#2563eb}
        .btn-danger{background:#dc2626;color:#fff;border-color:#dc2626}
        .alert{padding:12px;border-radius:6px;margin-bottom:16px}
        .ok{background:#dcfce7;border:1px solid #86efac}
        .err{background:#fee2e2;border:1px solid #fca5a5}
        .bad{color:#b91c1c;font-weight:600}
        .good{color:#15803d}
        input,select{padding:6px;border:1px solid #cbd2d9;border-radius:6px}
        .row{margin-bottom:14px}
        form.inline{display:inline}
    </style>
</head>
<body>
<header>
    <strong>⚒ Крафтер</strong>
    <nav>
        <a href="{{ route('recipes.index') }}">Рецепты</a>
        <a href="{{ route('recipes.create') }}">Новый рецепт</a>
        <a href="{{ route('inventory.index') }}">Инвентарь</a>
    </nav>
    @if ($players->isNotEmpty())
        <form method="POST" action="{{ route('player.switch') }}" style="margin-left:auto">
            @csrf
            <label>Игрок:
                <select name="player_id" onchange="this.form.submit()">
                    @foreach ($players as $p)
                        <option value="{{ $p->id }}" @selected($p->id == $currentPlayerId)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </label>
        </form>
    @endif
</header>

<main>
    @if (session('success'))
        <div class="alert ok">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert err">
            <ul style="margin:0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
