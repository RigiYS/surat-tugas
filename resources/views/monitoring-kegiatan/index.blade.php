@extends('layouts.user_type.auth')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatable/datatable.min.css') }}">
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
                    name: 'no_st',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'start_date',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'end_date',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'kegiatan',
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
                url: `{{ route('datatable.monitoring-kegiatans') }}`,
                type: "GET"
            },
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
        });

        socket.on('monitoring-kegiatan.refresh', function() {
            datatable.ajax.reload()
        })

        $('#filter-kegiatan').on('submit', function(e) {
            e.preventDefault();
            const bulan = $('#filter-bulan').val()

            datatable.ajax.url(`{{ route('datatable.monitoring-kegiatans') }}?bulan=${bulan}`).load()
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
                                <h5>Data Monitoring Kegiatan</h5>
                            </div>
                            <button data-action="{{ route('monitoring-kegiatans.store') }}"
                                class="btn btn-sm btn-form-modal bg-gradient-primary">
                                <span class="fa fa-plus"></span> Tambah Data
                            </button>
                        </div>
                    </div>
                    <div class="card-body pb-2 pb-3">
                        <form action="" id="filter-kegiatan"
                            class="d-flex px-0 px-md-5 mx-0 mx-md-5 mb-5 align-items-end gap-2">
                            <div>
                                <label for="filter-bulan">Bulan</label>
                                <select id="filter-bulan" class="form-select select2 w-100" name="bulan">
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}"{{ (int) date('m') === $i ? ' selected' : '' }}>
                                            {{ date('F', strtotime("2001-{$i}-01")) }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mb-0">Filter</button>
                        </form>
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0 text-sm datatable">
                                <thead class="bg-dark">
                                    <tr>
                                        <th
                                            class="ps-4 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            No</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Nomor ST</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Tanggal Mulai</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Tanggal Selesai</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Kegiatan</th>
                                        <th class="text-uppercase text-secondary text-center text-xxs opacity-7 px-0">Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    @include('monitoring-kegiatan._modal-form')
                    @include('layouts._modal_delete')
                </div>
            </div>
        </div>
    </main>
@endsection
