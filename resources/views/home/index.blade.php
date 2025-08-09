<p>INDEX</p>

<!-- esto va en un archivo por ejemplo 'navbar_left.blade.php' donde va a estar el menu y la ultima opcion va a ser esto -->
<li class="menu-item">
    <a class="menu-link" href="{{ route('logout') }}"
        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="bx bx-power-off bx-md me-3"></i><span>Cerrar sesión</span>
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</li>