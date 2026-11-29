<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('convenios.*') ? 'active' : '' }}"
           href="{{ route('convenios.index') }}">
            <i class="bi bi-card-checklist me-1"></i> Convenios
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('promociones.*') ? 'active' : '' }}"
           href="{{ route('promociones.index') }}">
            <i class="bi bi-tag me-1"></i> Promociones
        </a>
    </li>
</ul>
