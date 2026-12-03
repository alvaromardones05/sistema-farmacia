@php
    $icono = $icono ?? 'bi-exclamation-triangle';
    $colorIcono = $colorIcono ?? 'danger';   // primary | danger | warning | info
    $codigo = $codigo ?? 500;
    $titulo = $titulo ?? 'Error inesperado';
    $descripcion = $descripcion ?? 'Ocurrió un problema. Intenta nuevamente.';

    $autenticado = false;
    try { $autenticado = auth()->check(); } catch (\Throwable $e) {}
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $codigo }} · {{ $titulo }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f6fa;
            --surface: #fff;
            --border: #e5e9f0;
            --text: #0f172a;
            --text-muted: #64748b;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-soft: #eef2ff;
            --danger: #dc2626;
            --danger-soft: #fef2f2;
            --warning: #d97706;
            --warning-soft: #fffbeb;
            --info: #0284c7;
            --info-soft: #f0f9ff;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #1c1d21;
                --surface: #232428;
                --border: #363740;
                --text: #ffffff;
                --text-muted: #8b949e;
                --primary-soft: rgba(47, 129, 247, 0.15);
                --primary: #2f81f7;
                --danger: #da3633;
                --danger-soft: rgba(218, 54, 51, 0.15);
                --warning: #bb8009;
                --warning-soft: rgba(187, 128, 9, 0.15);
                --info: #58a6ff;
                --info-soft: rgba(88, 166, 255, 0.15);
            }
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: var(--bg); color: var(--text);
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            padding: 1.5rem;
        }
        .error-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0,0,0,.08);
            max-width: 560px; width: 100%;
            padding: 2.5rem 2rem;
            text-align: center;
        }
        .error-icon {
            width: 72px; height: 72px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 2rem; margin-bottom: 1.25rem;
            background: var(--{{ $colorIcono }}-soft);
            color: var(--{{ $colorIcono }});
        }
        .error-code {
            font-size: .85rem; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: var(--text-muted); margin-bottom: .5rem;
        }
        .error-title { font-size: 1.5rem; font-weight: 700; margin: 0 0 .75rem; }
        .error-desc { color: var(--text-muted); margin: 0 0 2rem; line-height: 1.5; }
        .error-actions {
            display: flex; gap: .75rem; justify-content: center; flex-wrap: wrap;
        }
        .btn-app {
            display: inline-flex; align-items: center; gap: .45rem;
            padding: .7rem 1.2rem; border-radius: 12px;
            font-weight: 600; text-decoration: none;
            transition: all .15s; border: 1px solid transparent;
            font-size: .9rem; font-family: inherit; cursor: pointer;
        }
        .btn-primary-app { background: var(--primary); color: #fff; }
        .btn-primary-app:hover { background: var(--primary-hover); transform: translateY(-1px); }
        .btn-outline-app { background: transparent; border-color: var(--border); color: var(--text); }
        .btn-outline-app:hover { background: var(--primary-soft); border-color: var(--primary); color: var(--primary); }
        .debug-panel {
            margin-top: 2rem; text-align: left;
            background: var(--danger-soft); border: 1px solid var(--danger);
            border-radius: 12px; padding: 1rem;
            font-size: .78rem; font-family: 'SF Mono', Menlo, monospace;
            color: var(--danger); word-break: break-word;
        }
        .debug-panel strong { display: block; margin-bottom: .5rem; font-family: system-ui, sans-serif; }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">
            <i class="bi {{ $icono }}"></i>
        </div>
        <div class="error-code">Error {{ $codigo }}</div>
        <h1 class="error-title">{{ $titulo }}</h1>
        <p class="error-desc">{{ $descripcion }}</p>

        <div class="error-actions">
            @if($autenticado)
                <a href="{{ url('/dashboard') }}" class="btn-app btn-primary-app">
                    <i class="bi bi-house"></i> Ir al dashboard
                </a>
            @else
                <a href="{{ url('/login') }}" class="btn-app btn-primary-app">
                    <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
                </a>
            @endif

            <a href="{{ url('/') }}" class="btn-app btn-outline-app">
                <i class="bi bi-arrow-clockwise"></i> Volver al inicio
            </a>
        </div>

        @if(config('app.debug') && isset($exception))
            <div class="debug-panel">
                <strong>Detalles técnicos (solo en APP_DEBUG=true):</strong>
                {{ $exception->getMessage() ?: get_class($exception) }}
            </div>
        @endif
    </div>
</body>
</html>
