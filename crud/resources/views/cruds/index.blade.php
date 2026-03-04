<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Inscritos</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --surface2: #222535;
            --accent: #6c63ff;
            --accent2: #ff6584;
            --green: #43e97b;
            --text: #e8eaf0;
            --muted: #7b7f96;
            --border: rgba(255,255,255,0.07);
            --radius: 16px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 40px 32px;
        }

        body::before {
            content: '';
            position: fixed;
            top: -200px;
            right: -200px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(108,99,255,0.12) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -150px;
            left: -150px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,101,132,0.08) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .title-block h1 {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .title-block p {
            color: var(--muted);
            font-size: 0.875rem;
            margin-top: 4px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            background: var(--accent);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 20px rgba(108,99,255,0.35);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(108,99,255,0.5);
            background: #7d75ff;
        }

        .btn-primary::before { content: '+'; font-size: 1.2rem; }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: var(--surface2);
            border-bottom: 1px solid var(--border);
        }

        th {
            padding: 16px 20px;
            text-align: left;
            font-family: 'Syne', sans-serif;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s ease;
        }

        tbody tr:last-child { border-bottom: none; }

        tbody tr:hover { background: rgba(108,99,255,0.06); }

        td {
            padding: 16px 20px;
            font-size: 0.9rem;
            color: var(--text);
        }

        .badge-code {
            display: inline-block;
            background: rgba(108,99,255,0.15);
            color: var(--accent);
            border: 1px solid rgba(108,99,255,0.3);
            padding: 3px 10px;
            border-radius: 6px;
            font-family: 'Syne', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 14px;
            background: rgba(67,233,123,0.1);
            color: var(--green);
            border: 1px solid rgba(67,233,123,0.25);
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-edit:hover {
            background: rgba(67,233,123,0.2);
            transform: translateY(-1px);
        }

        .form-delete { display: inline; }

        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 14px;
            background: rgba(255,101,132,0.1);
            color: var(--accent2);
            border: 1px solid rgba(255,101,132,0.25);
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.82rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-delete:hover {
            background: rgba(255,101,132,0.2);
            transform: translateY(-1px);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }

        .empty-state p { font-size: 0.9rem; margin-top: 8px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .wrapper { animation: fadeUp 0.4s ease; }
    </style>
</head>
<body>
    <div class="wrapper">
        <header>
            <div class="title-block">
                <h1>Lista de Inscritos</h1>
                <p>Gestión de usuarios registrados</p>
            </div>
            <a href="{{ route('usuarios.create') }}" class="btn-primary">Nueva inscripción</a>
        </header>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                    <tr>
                        <td><span class="badge-code">{{ $usuario->codigo }}</span></td>
                        <td>{{ $usuario->nombre }}</td>
                        <td>{{ $usuario->correo }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('usuarios.edit', $usuario->codigo) }}" class="btn-edit">✎ Editar</a>
                                <form action="{{ route('usuarios.destroy', $usuario->codigo) }}" method="POST" class="form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">✕ Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <strong>Sin registros</strong>
                                <p>No hay usuarios inscritos aún.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>