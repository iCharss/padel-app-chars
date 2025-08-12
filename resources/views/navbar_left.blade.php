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
    <div class="app-brand demo">
        <a href="/" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ $logoUrl }}" alt="CheckIn" width="150px" class="icon-nav" />
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        <li class="menu-item" >
            <a href="#" class="menu-link">
                <img src="#" alt="CheckIn" class="icon-nav" />                
                <div class="text-truncate">Torneos</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link">
                <img src="#" alt="CheckIn" class="icon-nav" />
                <div class="text-truncate">Jugadores</div>
            </a>
        </li>


        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Finanzas</span>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link" aria-disabled="true">
                <img src="#" alt="CheckIn" class="icon-nav" />                
                <div class="text-truncate" data-i18n="Tables">Ranking</div>
            </a>
        </li>

    
        <li class="menu-item">
            <a href="#" class="menu-link disabled" aria-disabled="true">
                <img src="#" alt="CheckIn" class="icon-nav" />                
                <div class="text-truncate" data-i18n="Tables">Sedes</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link disabled" aria-disabled="true">
                <img src="#" alt="CheckIn" class="icon-nav" />                
                <div class="text-truncate" data-i18n="Tables">Sponsors</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link disabled" aria-disabled="true">
                <img src="#" alt="CheckIn" class="icon-nav" />                
                <div class="text-truncate" data-i18n="Tables">Finanzas</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link">
                <img src="#" alt="CheckIn" class="icon-nav" />
                <div class="text-truncate" data-i18n="Alerts">Clientes</div>
            </a>
        </li>


        <li class="menu-item">
            <a href="#" class="menu-link">
                <img src="#" alt="CheckIn" class="icon-nav" />
                <div class="text-truncate" data-i18n="Alerts">usuarios</div>
            </a>
        </li>


        <li class="menu-item">
            <a href="#" class="menu-link">
                <img src="#" alt="CheckIn" class="icon-nav" />
                <div class="text-truncate" data-i18n="Alerts">roles y permisos</div>
            </a>
        </li>

    
        <li class="menu-item">
            <a href="#" class="menu-link" aria-disabled="true">
                <img src="#" alt="CheckIn" class="icon-nav" />                
                <div class="text-truncate" data-i18n="Tables">Integraciones</div>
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