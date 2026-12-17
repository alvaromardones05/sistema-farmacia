@extends('layouts.app')

@section('title', 'Mi perfil')

@push('styles')
<style>
.profile-page { max-width: 980px; margin: 0 auto; }
.profile-hero {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    padding: 1.5rem;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
}
.profile-avatar {
    width: 84px;
    height: 84px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--primary-soft);
    color: var(--primary);
    border: 3px solid var(--surface);
    box-shadow: 0 0 0 1px var(--border);
    font-size: 2rem;
    font-weight: 800;
}
.profile-card {
    height: 100%;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
}
.profile-card-header {
    display: flex;
    align-items: center;
    gap: .65rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    font-weight: 700;
}
.profile-card-header i { color: var(--primary); }
.profile-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
}
.profile-info-item {
    min-width: 0;
    padding: 1.1rem 1.25rem;
    border-bottom: 1px solid var(--border);
}
.profile-info-item:nth-child(odd) { border-right: 1px solid var(--border); }
.profile-info-item:nth-last-child(-n + 2) { border-bottom: 0; }
.profile-info-label {
    display: block;
    margin-bottom: .3rem;
    color: var(--text-muted);
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
}
.profile-info-value {
    color: var(--text);
    font-weight: 600;
    word-break: break-word;
}
.profile-status {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
}
.profile-status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--success);
}
.profile-status.inactive .profile-status-dot { background: var(--danger); }
@media (max-width: 576px) {
    .profile-hero { align-items: flex-start; }
    .profile-avatar { width: 68px; height: 68px; font-size: 1.55rem; }
    .profile-info-grid { grid-template-columns: 1fr; }
    .profile-info-item:nth-child(odd) { border-right: 0; }
    .profile-info-item:nth-last-child(-n + 2) { border-bottom: 1px solid var(--border); }
    .profile-info-item:last-child { border-bottom: 0; }
}
</style>
@endpush

@section('content')
@php
    $nombreCompleto = trim(($user->name ?? '') . ' ' . ($user->apellidos ?? ''));
    $iniciales = collect(explode(' ', $nombreCompleto))
        ->filter()
        ->take(2)
        ->map(fn ($parte) => mb_substr($parte, 0, 1))
        ->implode('');
    $rol = $user->roles->pluck('name')->first() ?? 'Sin rol asignado';
@endphp

<div class="profile-page">
    <header class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">Mi perfil</h1>
            <p class="text-muted mb-0">Información de tu cuenta en el sistema</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>
            Volver
        </a>
    </header>

    <section class="profile-hero mb-3">
        <div class="profile-avatar">{{ strtoupper($iniciales ?: 'U') }}</div>

        <div class="min-w-0">
            <h2 class="h4 mb-1">{{ $nombreCompleto ?: 'Usuario' }}</h2>
            <div class="text-muted mb-2">{{ $user->email }}</div>
            <span class="badge text-bg-primary-subtle">{{ $rol }}</span>
        </div>
    </section>

    <div class="row g-3">
        <div class="col-lg-8">
            <section class="profile-card">
                <div class="profile-card-header">
                    <i class="bi bi-person-vcard"></i>
                    Datos personales
                </div>

                <div class="profile-info-grid">
                    <div class="profile-info-item">
                        <span class="profile-info-label">Nombre</span>
                        <div class="profile-info-value">{{ $user->name ?: 'No registrado' }}</div>
                    </div>

                    <div class="profile-info-item">
                        <span class="profile-info-label">Apellidos</span>
                        <div class="profile-info-value">{{ $user->apellidos ?: 'No registrado' }}</div>
                    </div>

                    <div class="profile-info-item">
                        <span class="profile-info-label">RUT</span>
                        <div class="profile-info-value">{{ $user->rut ?: 'No registrado' }}</div>
                    </div>

                    <div class="profile-info-item">
                        <span class="profile-info-label">Teléfono</span>
                        <div class="profile-info-value">{{ $user->telefono ?: 'No registrado' }}</div>
                    </div>

                    <div class="profile-info-item">
                        <span class="profile-info-label">Correo electrónico</span>
                        <div class="profile-info-value">{{ $user->email ?: 'No registrado' }}</div>
                    </div>

                    <div class="profile-info-item">
                        <span class="profile-info-label">Registro técnico</span>
                        <div class="profile-info-value">{{ $user->numero_registro_tecnico ?: 'No registrado' }}</div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-4">
            <section class="profile-card">
                <div class="profile-card-header">
                    <i class="bi bi-shield-check"></i>
                    Cuenta
                </div>

                <div class="profile-info-grid" style="grid-template-columns: 1fr;">
                    <div class="profile-info-item" style="border-right:0; border-bottom:1px solid var(--border);">
                        <span class="profile-info-label">Rol</span>
                        <div class="profile-info-value">{{ $rol }}</div>
                    </div>

                    <div class="profile-info-item {{ $user->activo ? '' : 'inactive' }}" style="border-right:0; border-bottom:1px solid var(--border);">
                        <span class="profile-info-label">Estado</span>
                        <div class="profile-info-value profile-status">
                            <span class="profile-status-dot"></span>
                            {{ $user->activo ? 'Cuenta activa' : 'Cuenta inactiva' }}
                        </div>
                    </div>

                    <div class="profile-info-item" style="border-right:0; border-bottom:1px solid var(--border);">
                        <span class="profile-info-label">Último inicio de sesión</span>
                        <div class="profile-info-value">
                            {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Sin registro' }}
                        </div>
                    </div>

                    <div class="profile-info-item" style="border-right:0; border-bottom:0;">
                        <span class="profile-info-label">Cuenta creada</span>
                        <div class="profile-info-value">
                            {{ $user->created_at ? $user->created_at->format('d/m/Y') : 'No disponible' }}
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
