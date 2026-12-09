@php
    $players = \App\Models\User::orderBy('name')->get();
    $currentPlayerId = (int) session('player_id', $players->first()?->id ?? 0);
@endphp
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Crafter')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap-grid.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-reboot.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-utilities.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('recipes.index') }}">Крафтер</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('recipes.index', 'recipes.show') ? 'active' : '' }}"
                       href="{{ route('recipes.index') }}">Рецепты</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('recipes.create') ? 'active' : '' }}"
                       href="{{ route('recipes.create') }}">Новый рецепт</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}"
                       href="{{ route('inventory.index') }}">Инвентарь</a>
                </li>
            </ul>

            @if (Route::has('player.switch') && $players->isNotEmpty())
                <form method="POST" action="{{ route('player.switch') }}" class="d-flex align-items-center gap-2">
                    @csrf
                    <label for="player_id" class="text-white-50 small mb-0 text-nowrap">Игрок</label>
                    <select name="player_id" id="player_id" class="form-select form-select-sm"
                            onchange="this.form.submit()">
                        @foreach ($players as $p)
                            <option value="{{ $p->id }}" @selected($p->id == $currentPlayerId)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
</body>
</html>
