@extends('layout')

@section('content')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-6">
                    <div class="card-header d-flex pb-0 gap-4 align-items-center">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <h5 class="col-md-8 mb-0">
                            {{ isset($user) ? 'Editar' : 'Nuevo' }}
                        </h5>
                    </div>
                    <div class="card-body pt-4">
                        <div id="validationErrors"></div>
                        <form id="userForm" method="POST" enctype="multipart/form-data"
                            action="{{ isset($user) ? route('users.update', $user->id) : route('users.store') }}">
                            @csrf
                            @if(isset($user))
                                @method('PUT')
                            @endif
                            <div class="row g-6">
                                <div class="col-md-6 mt-5">
                                    <label for="name" class="form-label">Nombre</label>
                                    <input
                                        class="form-control"
                                        type="text"
                                        id="name"
                                        placeholder="Nombre"
                                        name="name"
                                        value="{{ isset($user) ? $user->name : old('name') }}"
                                        required autofocus />
                                </div>

                                <div class="col-md-6 mt-5">
                                    <label for="email" class="form-label">Email</label>
                                    <input
                                        class="form-control"
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ isset($user) ? $user->email : old('email') }}"
                                        @if(isset($user)) disabled @else required @endif
                                        placeholder="Email" />
                                    
                                    @if(isset($user))
                                        <input type="hidden" name="email" value="{{ $user->email }}">
                                    @endif
                                </div>

                                <div class="col-md-6 mt-5">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group input-group-merge mb-3 form-password-toggle">
                                        <input type="password" 
                                            id="password" 
                                            class="form-control" 
                                            name="password"
                                            @if(!isset($user)) required @endif
                                            placeholder="{{ isset($user) ? 'Déjelo en blanco para no cambiar' : 'Password' }}" />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>

                                <div class="col-md-6 mt-5">
                                    <label for="password_confirmation" class="form-label">Confirmar password</label>
                                    <div class="input-group input-group-merge form-password-toggle">
                                        <input type="password" 
                                            id="password_confirmation" 
                                            class="form-control" 
                                            name="password_confirmation"
                                            @if(!isset($user)) required @endif
                                            placeholder="{{ isset($user) ? 'Déjelo en blanco para no cambiar' : 'Confirmar Password' }}" />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="mt-6">
                                <button type="submit" class="btn btn-primary me-3">
                                    {{ isset($user) ? 'Actualizar' : 'Guardar' }}
                                </button>
                                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                    <!-- /Account -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scriptsJs')
<script>
    $(document).ready(function () {
        
        $('.form-password-toggle').on('click', '.input-group-text, .input-group-text i', function() {
            const $group = $(this).closest('.input-group');
            const $input = $group.find('input');
            const $icon = $group.find('i');
            const type = $input.attr('type') === 'password' ? 'text' : 'password';
            $input.attr('type', type);
            $icon.toggleClass('bx-hide bx-show');
        });

        $('#userForm').on('submit', function (e) {
            e.preventDefault();

            $('#blockUI').show(); //loader esta en layout.blade

            const form = this;
            const formData = new FormData(form);

            submitForm(formData, form.action)
                .done((res) => {
                    localStorage.setItem('successMessage', res.message);
                    window.location.href = res.redirect;
                })
                .fail(function (xhr) {
                    $('#blockUI').hide();

                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let html = '<div class="alert alert-danger alert-dismissible fade show" role="alert"><ul class="mb-0">';
                        for (let field in errors) {
                            errors[field].forEach(msg => {
                                html += `<li>${msg}</li>`;
                            });
                        }
                        html += '</ul><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                        $('#validationErrors').html(html);
                    } else {
                        console.error(xhr.responseText);
                        Swal.fire('Error', 'Ocurrió un error inesperado', 'error');
                    }
                });
        });

        function submitForm(formData, actionUrl) {
            return $.ajax({
                url: actionUrl,
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
        }
    });
</script>
@endsection
