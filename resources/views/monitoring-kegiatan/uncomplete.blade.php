@extends('layouts.user_type.auth')

@push('styles')
    <style>
        .truncate {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
@endpush

@section('content')
    <main class="main-content">
        <div class="row">
            <div class="col-12">
                <div class="card mx-4 mb-4">
                    <div class="pb-0 card-header">
                        <div class="flex-row d-flex justify-content-between">
                            <div>
                                <h5>Data Monitoring Kegiatan yang belum di upload</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pb-2 pb-3">
                        <div class="row align-items-center">
                            <div class="col-md-9 col-12">
                                <form action="" id="filter-kegiatan" class="d-flex mb-5 align-items-end gap-2 w-100">
                                    <div>
                                        <label for="filter-tahun">Tahun</label>
                                        <select id="filter-tahun" class="form-select select2" name="tahun">
                                            @for ($i = 2024; $i <= (int) date('Y'); $i++)
                                                <option
                                                    value="{{ $i }}"{{ (int) date('Y') === $i ? ' selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary mb-0">Filter</button>
                                </form>
                            </div>
                        </div>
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
                                            Kegiatan</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Tanggal Mulai</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Tanggal Selesai</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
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

        #filter-tahun {
            width: 100px;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/plugins/datatable/datatable.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatable/datatable.bootstrap5.min.js') }}"></script>
    <script>
        const currYear = {{ date('Y') }};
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
                    data: 'no',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'no_st',
                    data: 'no_st',
                    class: 'text-center',
                    searchable: true,
                    orderable: true
                },
                {
                    name: 'kegiatan',
                    data: 'kegiatan',
                    class: 'text-center truncate',
                    searchable: true,
                    orderable: true
                },
                {
                    name: 'start_date',
                    data: 'start_date',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'end_date',
                    data: 'end_date',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
            ],
            ajax: {
                url: `{{ route('datatable.without-monitoring-kegiatans') }}?tahun=${currYear}`,
                type: "GET"
            },
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            createdRow: function(row) {
                $(row).find(".truncate").each(function() {
                    $(this).attr("title", this.innerText);
                });
            }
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

            const tahun = $('#filter-tahun').val()

            await datatable.ajax.url(
                `{{ route('datatable.without-monitoring-kegiatans') }}?tahun=${tahun}`
            ).load(() => Swal.close())
        })

        $('#filter-tahun').select2({
            placeholder: 'Tahun',
        })
    </script>
@endpush
