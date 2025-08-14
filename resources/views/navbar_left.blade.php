<style>
li.menu-item a img.icon-nav {
    margin-right: 6px;
}

li.menu-item a {
    color: #fafafa !important;
}

.menu-link.disabled {
    color: #aaa;
    pointer-events: none;
    opacity: 0.6;
    cursor: not-allowed;
}
</style>

@php
    $client = Auth::user()->client ?? null;
    $logoUrl = ($client && $client->logo && $client->logo->url)
        ? $client->logo->getFullUrl()
        : asset('img/icon/logo_simplestay.png');
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <ul class="menu-inner py-1">

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">General</span>
        </li>

        <li class="menu-item" >
            <a href="/admin" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>               
                <div class="text-truncate">Home</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Organización</span>
        </li>

        <li class="menu-item" >
            <a href="#" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>               
                <div class="text-truncate">Torneos</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>
                <div class="text-truncate">Jugadores</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>              
                <div class="text-truncate">Ranking</div>
            </a>
        </li>

    
        <li class="menu-item">
            <a href="#" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>             
                <div class="text-truncate">Sedes</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>                
                <div class="text-truncate">Sponsors</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>               
                <div class="text-truncate">Finanzas</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Admin</span>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>
                <div class="text-truncate" data-i18n="Alerts">Clientes</div>
            </a>
        </li>


        <li class="menu-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
            <a href="{{ route('users.index') }}" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>
                <div class="text-truncate" data-i18n="Alerts">Usuarios</div>
            </a>
        </li>


        <li class="menu-item">
            <a href="#" class="menu-link d-flex gap-2">
                <i class="bi bi-person-fill"></i>
                <div class="text-truncate" data-i18n="Alerts">Roles y permisos</div>
            </a>
        </li>
        
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text"></span>
        </li>

        <li class="menu-item">
            <a class="menu-link" href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bx bx-power-off bx-md me-3"></i><span>Cerrar sesión</span>
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</aside>