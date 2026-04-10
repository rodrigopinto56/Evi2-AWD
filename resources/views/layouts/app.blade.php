<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halcon Web App – @yield('title', 'Dashboard')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; color: #333; }
        nav { background: #1a1a2e; color: #fff; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; }
        nav a { color: #ccc; text-decoration: none; margin-right: 16px; }
        nav a:hover { color: #fff; }
        .nav-brand { font-weight: bold; font-size: 1.2rem; color: #4CAF50; margin-right: 24px; }
        main { max-width: 1100px; margin: 32px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 8px; padding: 24px; margin-bottom: 24px; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        h1 { font-size: 1.5rem; margin-bottom: 16px; }
        h2 { font-size: 1.2rem; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f0f0f0; font-weight: 600; }
        tr:hover td { background: #fafafa; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 5px; text-decoration: none; font-size: .875rem; cursor: pointer; border: none; }
        .btn-primary   { background: #4CAF50; color: #fff; }
        .btn-secondary { background: #607D8B; color: #fff; }
        .btn-danger    { background: #e53935; color: #fff; }
        .btn-warning   { background: #FB8C00; color: #fff; }
        .btn-info      { background: #039BE5; color: #fff; }
        .btn-sm        { padding: 5px 10px; font-size: .8rem; }
        form.inline    { display: inline; }
        label { display: block; margin-bottom: 4px; font-weight: 600; font-size: .875rem; }
        input[type=text], input[type=email], input[type=password], input[type=datetime-local],
        select, textarea {
            width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px;
            font-size: .9rem; margin-bottom: 14px;
        }
        textarea { min-height: 80px; }
        .form-row { display: flex; gap: 16px; flex-wrap: wrap; }
        .form-row .form-group { flex: 1; min-width: 200px; }
        .alert { padding: 12px 16px; border-radius: 5px; margin-bottom: 16px; }
        .alert-success { background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; }
        .alert-danger  { background: #ffebee; border: 1px solid #ef9a9a; color: #c62828; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 10px; font-size: .75rem; font-weight: 600; }
        .badge-ordered    { background: #e3f2fd; color: #1565c0; }
        .badge-in_process { background: #fff3e0; color: #e65100; }
        .badge-in_route   { background: #f3e5f5; color: #6a1b9a; }
        .badge-delivered  { background: #e8f5e9; color: #2e7d32; }
        .badge-canceled   { background: #fce4ec; color: #880e4f; }
        .badge-active     { background: #e8f5e9; color: #2e7d32; }
        .badge-inactive   { background: #eeeeee; color: #616161; }
        .stat-grid { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 24px; }
        .stat-card { flex: 1; min-width: 150px; background: #fff; border-radius: 8px; padding: 20px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .stat-card .number { font-size: 2rem; font-weight: bold; }
        .stat-card .label  { font-size: .85rem; color: #666; }
    </style>
</head>
<body>
<nav>
    <div>
        <span class="nav-brand">🦅 Halcon</span>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('orders.index') }}">Órdenes</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('users.index') }}">Usuarios</a>
                <a href="{{ route('orders.archived') }}">Archivadas</a>
            @endif
        @endauth
    </div>
    <div>
        @auth
            <span style="color:#aaa;font-size:.85rem;margin-right:12px;">
                {{ auth()->user()->name }} ({{ auth()->user()->role->name }})
            </span>
            <form class="inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-secondary btn-sm" type="submit">Salir</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Iniciar sesión</a>
        @endauth
    </div>
</nav>
<main>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="padding-left:16px">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
