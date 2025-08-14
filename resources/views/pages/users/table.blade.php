<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Verificado</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody class="table-border-bottom-0">
        @forelse($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>
                <span class="badge bg-label-success">
                    Verificado
                </span>
            </td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td class="text-end">
                <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('users.edit', $user->id) }}">
                            <i class="bx bx-edit-alt me-1"></i> Editar
                        </a>
                        <a class="dropdown-item delete-btn" href="javascript:void(0);"
                        data-id="{{ $user->id }}" 
                        data-name="{{ $user->name }}">
                            <i class="bx bx-trash me-1"></i> Eliminar
                        </a>
                    </div>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">No hay información disponible</td>
        </tr>
        @endforelse
    </tbody>
</table>