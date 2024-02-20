@extends('layouts.user_type.auth')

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
                        @if (!empty($dokumen))
                            <div class="alert alert-danger text-white">
                                <i class="fas fa-exclamation-triangle"></i> Terdapat dokumen yang belum
                                diupload lebih dari <strong>10 hari!</strong>
                            </div>
                        @endif
                        <form action="" id="filter-kegiatan"
                            class="d-flex px-0 px-md-5 mx-0 mx-md-5 mb-5 align-items-end gap-2">
                            <div>
                                <label for="tim_anggaran_id">PIC</label>
                                <select name="tim_anggaran_id" id="filter-tim_anggaran_id"
                                    class="form-control w-100 filter-tim_anggaran_id">
                                </select>
                            </div>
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

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatable/datatable.min.css') }}">
    <style>
        .filter-tim_anggaran_id {
            min-width: 200px;
        }

        .select2-container--default .select2-selection--single .select2-selection__clear {
            height: 40.8px;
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

        $('#filter-kegiatan').on('submit', async function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Fetching data from server!',
                didOpen: () => {
                    Swal.showLoading()
                }
            })

            const bulan = $('#filter-bulan').val()
            const tim_anggaran_id = $('#filter-tim_anggaran_id').val()

            await datatable.ajax.url(
                `{{ route('datatable.monitoring-kegiatans') }}?bulan=${bulan}&tim_anggaran_id=${tim_anggaran_id}`
            ).load(() => Swal.close())
        })

        $('#filter-tim_anggaran_id').select2({
            placeholder: 'PIC',
            allowClear: true,
            ajax: {
                url: '{{ route('api.tim-anggaran') }}',
                dataType: 'json'
            }
        })
    </script>
@endpush
