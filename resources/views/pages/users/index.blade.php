@extends('layout')

@section('content')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header row align-items-center pb-0">
                        <div id="successMessageContainer"></div>
                        <h5 class="col-md-4">Total: <span id="totalData">{{ $totalUsers }}</span></h5>
                        <div class="col-md-8 d-flex justify-content-lg-end">
                            <form id="filterForm" action="{{ route('users.index') }}" method="GET" class="d-flex mb-3 flex-wrap flex-lg-nowrap gap-2">
                                <input type="text" name="name" value="{{ request('name') }}" class="form-control" placeholder="Nombre">
                                <input type="text" name="email" value="{{ request('email') }}" class="form-control" placeholder="Email">
                                <button type="submit" class="btn btn-primary">Buscar</button>
                                <button type="button" class="btn btn-primary" onclick="window.location.href='{{ route('users.index') }}'">
                                    <i class="bi bi-trash3"></i>
                                </button>

                                <button type="button" class="btn btn-outline-secondary account-image-reset"
                                onclick="window.location.href='{{ route('users.create') }}'">
                                <i class="bi bi-person-plus d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Nuevo</span>
                                </button>

                            </form>
                        </div>
                    </div>

                    <div id="data-table" class="table-responsive text-nowrap">
                        @include('pages.users.table', ['users' => $users])
                    </div>
                    <div id="pagination">
                        @include('pages.pagination', ['paginator' => $users])
                    </div>
                </div>            
            </div>
        </div>
    </div>
</div>
@endsection

@section('scriptsJs')
<script>

    $(document).ready(function() {
        $('form').on('submit', function(e) {
            e.preventDefault(); 
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            var userId = $(this).data('id');
            var userName = $(this).data('name');
            var deleteUrl = "{{ route('users.destroy', ':id') }}".replace(':id', userId);
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to delete the user: " + userName,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#696cff',
                cancelButtonColor: '#8592a3',
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: deleteUrl,
                        type: 'DELETE',
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'The user has been deleted.',
                                'success'
                            ).then(() => {
                                loadPage("{{ route('users.index') }}");
                            });
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'An error occurred while deleting the user.',
                                'error'
                            );
                        }
                    });
                }
            });
        });

        const message = localStorage.getItem('successMessage');
        if (message) {
            const html = `
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            document.getElementById('successMessageContainer').innerHTML = html;
            localStorage.removeItem('successMessage');
        }

    });

    $('#filterForm').on('submit', function(e) {
        e.preventDefault();
        loadPage("{{ route('users.index') }}", $(this).serialize());
    });

</script>
@endsection