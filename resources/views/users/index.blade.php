@extends('layouts.user_type.auth')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatable/datatable.min.css') }}">
    <style>
        .image-users {
            max-width: 90px;
            max-heigt: 70px;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/plugins/datatable/datatable.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatable/datatable.bootstrap5.min.js') }}"></script>
    <script>
        const datatable = $('.datatable').DataTable({
            preprocessing: true,
            serverSide: true,
            "language": {
                "paginate": {
                    "previous": "<",
                    "next": ">"
                }
            },
            columns: [{
                    name: 'no',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'photo',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'nip',
                    class: 'text-center',
                },
                {
                    name: 'name',
                    class: 'text-center',
                },
                {
                    name: 'unit_kerja.name',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'role',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'jabatan_dalam_tim',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'user.name',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'created_at',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'aksi',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
            ],
            ajax: {
                url: `{{ route('datatable.users') }}`,
                type: "GET"
            },
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
        });

        $('.datatable').bind('ajax.refresh', function() {
            datatable.ajax.reload()
        })
    </script>
@endpush

@section('content')
    <main class="main-content">
        <div class="row">
            <div class="col-12">
                <div class="card mx-4 mb-4">
                    <div class="pb-0 card-header">
                        <div class="flex-row d-flex justify-content-between">
                            <div>
                                <h5>Data Pengguna</h5>
                            </div>
                            <button data-action="{{ route('users.store') }}"
                                class="btn btn-sm btn-form-modal bg-gradient-primary">
                                <span class="fa fa-plus"></span> Tambah Data
                            </button>
                        </div>
                    </div>
                    <div class="card-body pb-2 pb-3">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0 text-sm datatable">
                                <thead class="bg-dark">
                                    <tr>
                                        <th
                                            class="ps-4 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            No</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Foto</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            NIP</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Nama</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Unit Kerja</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Role</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Jabatan Dalam Tim</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Dibuat Oleh</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Dibuat Pada</th>
                                        <th class="text-uppercase text-secondary text-center text-xxs opacity-7 px-0">Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    @include('users._modal-form')
                    @include('layouts._modal_delete')
                </div>
            </div>
        </div>
    </main>
@endsection
