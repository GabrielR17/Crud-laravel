<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Inscripción</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --accent: #43e97b;
            --accent-dim: rgba(67,233,123,0.12);
            --accent-border: rgba(67,233,123,0.25);
            --text: #e8eaf0;
            --muted: #7b7f96;
            --border: rgba(255,255,255,0.08);
            --radius: 16px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        body::before {
            content: '';
            position: fixed;
            top: -200px;
            left: 50%;
            transform: translateX(-50%);
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(67,233,123,0.07) 0%, transparent 65%);
            pointer-events: none;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 40px;
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 1;
            animation: slideUp 0.35s ease;
        }

        .card-header {
            margin-bottom: 32px;
            text-align: center;
        }

        .icon-wrap {
            width: 52px;
            height: 52px;
            background: var(--accent-dim);
            border: 1px solid var(--accent-border);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin: 0 auto 16px;
        }

        h1 {
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text);
        }

        .card-header p {
            color: var(--muted);
            font-size: 0.875rem;
            margin-top: 6px;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            transition: all 0.2s;
            outline: none;
        }

        input:focus {
            border-color: var(--accent);
            background: var(--accent-dim);
            box-shadow: 0 0 0 3px rgba(67,233,123,0.1);
        }

        input[readonly] {
            opacity: 0.45;
            cursor: not-allowed;
        }

        input::placeholder { color: rgba(255,255,255,0.2); }

        .readonly-hint {
            font-size: 0.75rem;
            color: var(--muted);
            margin-top: 5px;
        }

        .btn-row {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .btn-update {
            flex: 1;
            padding: 13px;
            background: var(--accent);
            color: #0f1117;
            border: none;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-size: 0.95rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 20px rgba(67,233,123,0.2);
        }

        .btn-update:hover {
            filter: brightness(1.1);
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(67,233,123,0.35);
        }

        .btn-back {
            padding: 13px 20px;
            background: rgba(255,255,255,0.05);
            color: var(--muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            display: flex;
            align-items: center;
        }

        .btn-back:hover {
            background: rgba(255,255,255,0.08);
            color: var(--text);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <div class="icon-wrap">✎</div>
            <h1>Editar Inscripción</h1>
            <p>Modifica los datos del usuario</p>
        </div>

        <form method="POST" action="{{ route('usuarios.update', $usuario->codigo) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="codigo">Código</label>
                <input type="text" id="codigo" name="codigo" value="{{ $usuario->codigo }}" readonly>
                <span class="readonly-hint">El código no puede modificarse</span>
            </div>

            <div class="form-group">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" value="{{ $usuario->nombre }}" required>
            </div>

            <div class="form-group">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" value="{{ $usuario->correo }}" required>
            </div>

            <div class="btn-row">
                <a href="{{ route('usuarios.index') }}" class="btn-back">← Volver</a>
                <button type="submit" class="btn-update">Actualizar</button>
            </div>
        </form>
    </div>
</body>
</html>