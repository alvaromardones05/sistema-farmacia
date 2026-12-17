@extends('layouts.app')

@section('title', 'Pacientes')

@section('content')

<style>
    .pc { --pc-border:#e5e7eb; --pc-muted:#6b7280; --pc-soft:#f9fafb; }
    .pc-eyebrow { font-size:.75rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--pc-muted); }
    .pc-title   { font-size:1.6rem; font-weight:700; margin:0; }
    .pc-sub     { color:var(--pc-muted); margin:0; }

    .pc-card { border:1px solid var(--pc-border); border-radius:14px; background:#fff; overflow:hidden; }
    .pc-toolbar { display:flex; flex-wrap:wrap; gap:.6rem; align-items:center; padding:.85rem 1rem;
                  border-bottom:1px solid var(--pc-border); background:var(--pc-soft); }
    .pc-search { position:relative; flex:1; min-width:240px; max-width:460px; }
    .pc-search i { position:absolute; left:.8rem; top:50%; transform:translateY(-50%); color:var(--pc-muted); }
    .pc-search input { padding-left:2.2rem; }

    .pc-table { margin:0; }
    .pc-table thead th { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:var(--pc-muted);
                         font-weight:600; background:#fff; border-bottom:1px solid var(--pc-border); white-space:nowrap; padding:.8rem 1rem; }
    .pc-table td { padding:.8rem 1rem; vertical-align:middle; border-color:var(--pc-border); }
    .pc-row { cursor:pointer; transition:background .12s; }
    .pc-row:hover { background:var(--pc-soft); }

    .pc-persona { display:flex; align-items:center; gap:.75rem; }
    .pc-avatar { width:38px; height:38px; border-radius:50%; background:#e0e7ff; color:#3730a3; font-weight:700;
                 font-size:.82rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .pc-nombre { font-weight:600; line-height:1.2; }
    .pc-rut    { font-size:.8rem; color:var(--pc-muted); font-variant-numeric:tabular-nums; }

    .pc-tag { display:inline-flex; align-items:center; gap:.35rem; padding:.18rem .6rem; border-radius:999px; font-size:.78rem; font-weight:600; }
    .pc-tag.conv  { background:#eff6ff; color:#1d4ed8; }
    .pc-tag.libre { background:#f3f4f6; color:#6b7280; }

    .pc-go { color:#9ca3af; font-size:1.1rem; transition:.15s; }
    .pc-row:hover .pc-go { color:#2563eb; transform:translateX(3px); }

    .pc-empty { text-align:center; padding:3.5rem 1rem; color:var(--pc-muted); }
    .pc-empty i { font-size:2.4rem; color:#cbd5e1; }

    .pc-foot { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;
               padding:.8rem 1rem; border-top:1px solid var(--pc-border); font-size:.85rem; color:var(--pc-muted); }
    .pc-foot .pagination { margin:0; }
</style>

<div class="container-fluid px-0 pc">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <p class="pc-eyebrow mb-1">Atención</p>
            <h1 class="pc-title">Pacientes</h1>
            <p class="pc-sub">Busca a un paciente para ver su historial de compras y recetas.</p>
        </div>
        <a href="{{ route('pacientes.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Nuevo paciente
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center">
            <i class="bi bi-check-circle me-2"></i><div>{{ session('success') }}</div>
        </div>
    @endif

    <div class="pc-card">

        {{-- BUSCADOR --}}
        <form method="GET" class="pc-toolbar">
            <div class="pc-search">
                <i class="bi bi-search"></i>
                <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control"
                       placeholder="Buscar por RUT, nombre o apellido" autofocus>
            </div>
            <button class="btn btn-primary">Buscar</button>
            @if (request('buscar'))
                <a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg me-1"></i> Limpiar
                </a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table pc-table">
                <thead>
                    <tr>
                        <th>Paciente</th>
                        <th>Convenio</th>
                        <th>Teléfono</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pacientes as $paciente)
                        @php
                            $nombre = $paciente->nombreCompleto();
                            $iniciales = collect(preg_split('/\s+/', trim($nombre)))->filter()->take(2)
                                ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                            $urlShow = route('pacientes.show', $paciente);
                        @endphp
                        <tr class="pc-row" onclick="if (!event.target.closest('a, button')) window.location.href='{{ $urlShow }}'">
                            <td>
                                <div class="pc-persona">
                                    <span class="pc-avatar">{{ $iniciales }}</span>
                                    <div>
                                        <div class="pc-nombre">{{ $nombre }}</div>
                                        <div class="pc-rut">{{ $paciente->rut }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($paciente->convenio)
                                    <span class="pc-tag conv"><i class="bi bi-shield-check"></i> {{ $paciente->convenio->nombre }}</span>
                                @else
                                    <span class="pc-tag libre">Particular</span>
                                @endif
                            </td>
                            <td>
                                @if ($paciente->telefono)
                                    <i class="bi bi-telephone text-muted me-1"></i>{{ $paciente->telefono }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ $urlShow }}" class="pc-go" title="Ver ficha" aria-label="Ver ficha de {{ $nombre }}">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="pc-empty">
                                    <i class="bi bi-people"></i>
                                    @if (request('buscar'))
                                        <p class="mt-2 mb-3">No encontramos pacientes para «{{ request('buscar') }}».</p>
                                        <a href="{{ route('pacientes.create') }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-person-plus me-1"></i> Registrar nuevo paciente
                                        </a>
                                    @else
                                        <p class="mt-2 mb-3">Aún no hay pacientes registrados.</p>
                                        <a href="{{ route('pacientes.create') }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-person-plus me-1"></i> Registrar el primero
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pacientes->count())
            <div class="pc-foot">
                <span>
                    @if (method_exists($pacientes, 'total'))
                        Mostrando {{ $pacientes->firstItem() }}–{{ $pacientes->lastItem() }} de {{ $pacientes->total() }}
                    @endif
                </span>
                {{ $pacientes->links() }}
            </div>
        @endif
    </div>

</div>
@endsection