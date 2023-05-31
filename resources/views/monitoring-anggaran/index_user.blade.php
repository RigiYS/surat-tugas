@extends('layouts.user_type.auth')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatable/datatable.min.css') }}">
    <link rel="stylesheet" href="../assets/plugins/select2/select2.min.css" />
    <link rel="stylesheet" href="../assets/plugins/select2/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="../assets/plugins/select2/select2-custom.css" />
@endpush

@push('scripts')
    <script src="../assets/plugins/select2/select2.min.js"></script>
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
                    name: 'date',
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
                    name: 'lokasi',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'anggaran',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'realisasi',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'cara-bayar',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'dokumen_undangan',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'dokumen_st',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'note',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'penyelesaian_keuangan',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    name: 'kppn_sp2d',
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
            ],
            ajax: {
                url: `{{ route('datatable.monitoring-anggaran-users') }}`,
                type: "GET"
            },
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
        });

        socket.on('monitoring-anggaran.refresh', function() {
            datatable.ajax.reload()
        })

        const changeStatusAnggaran = (id, data) => {
            let url = '{{ route('monitoring-anggarans.update_status', ':id') }}'
            url = url.replace(':id', id)
            data._method = 'PUT'
            data._token = $('[name=_token]').val()

            $.ajax({
                method: 'POST',
                url,
                data,
                success: function(response) {
                    $('.datatable').trigger('ajax.refresh')
                    Swal.fire({
                        title: response.error ? 'Error!' : 'Success!',
                        text: response.error || response.success || response.message,
                        icon: response.error ? 'error' : 'success',
                        confirmButtonColor: '#3085d6',
                    })
                }
            })
        }

        $(document).on('click', '.btn-status-keuangan', function() {
            const id = $(this).data('id')
            Swal.fire({
                icon: 'question',
                title: 'Selesaikan Status Keangan?',
                confirmButtonText: 'Ya, Selesaikan',
                cancelButtonText: 'Tidak',
            }).then((data) => {
                if (data.isConfirmed) changeStatusAnggaran(id, {
                    'status_keuangan': 1
                })
            })
        })
        $(document).on('click', '.btn-kppn_sp2d', function() {
            const id = $(this).data('id')
            Swal.fire({
                icon: 'question',
                title: 'Selesaikan KPPN SP2D?',
                confirmButtonText: 'Ya, Selesaikan',
                cancelButtonText: 'Tidak',
            }).then((data) => {
                if (data.isConfirmed) changeStatusAnggaran(id, {
                    'kppn_sp2d': 1
                })
            })
        })

        $('#anggaran-pic').select2({
            placeholder: 'No ST',
            ajax: {
                url: '{{ route('api.tim-anggaran') }}',
                dataType: 'json'
            }
        }).on('select2:select', function(e) {
            Swal.fire({
                title: 'Fetching data from server!',
                didOpen: () => {
                    Swal.showLoading()
                }
            })
            const info_per_pic_route = `{{ route('api.monitoring-anggaran.get_info_per_pic', ':id') }}`
            datatable.ajax
                .url(`{{ route('datatable.monitoring-anggaran-users') }}?tim_anggaran_id=${e.target.value}`)
                .load()
            $.ajax({
                url: `${info_per_pic_route.replace(':id', e.target.value)}`,
                method: 'GET',
                success: function(response) {
                    Swal.close()
                    if (response.anggaran >= 0 && response.realisasi >= 0) {
                        $('#anggaran').val(formatCurrency(response.anggaran))
                        $('#realisasi').val(formatCurrency(response.realisasi))
                        $('#sisa').val(formatCurrency(response.anggaran - response.realisasi))
                    }
                },
                error: function(err) {
                    Swal.close()
                    Swal.fire({
                        title: 'Error!',
                        text: error.responseJSON?.message || "Internal Server Error",
                        icon: 'error',
                        confirmButtonColor: '#3085d6',
                    })
                }
            })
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
                                <h5>Data Monitoring Anggaran</h5>
                            </div>
                            @can('form-monitoring')
                                <button data-action="{{ route('monitoring-anggarans.store') }}"
                                    class="btn btn-sm btn-form-modal bg-gradient-primary">
                                    <span class="fa fa-plus"></span> Tambah Data
                                </button>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body pb-2 pb-3">
                        <form id="filter-monitoring-anggaran" action="" class="row px-0 px-md-5 mx-0 mx-md-5 mb-5">
                            <div class="col-md-2 col-12">
                                <label for="anggaran-pic">PIC</label>
                            </div>
                            <div class="col-md-10 col-12 mb-md-3 mb-2">
                                <select id="anggaran-pic" class="form-select select2 w-100" name="anggaran-pic"></select>
                            </div>

                            <div class="col-md-2 col-12">
                                <label for="pagu">Pagu Inspektorat Utama</label>
                            </div>
                            <div class="col-md-10 col-12 mb-md-3 mb-2">
                                <input id="pagu" type="text" class="form-control w-100" disabled>
                            </div>

                            <div class="col-md-2 col-12">
                                <label for="anggaran">Anggaran Total Per PIC</label>
                            </div>
                            <div class="col-md-10 col-12 mb-md-3 mb-2">
                                <input id="anggaran" type="text" class="form-control w-100" disabled>
                            </div>

                            <div class="col-md-2 col-12">
                                <label for="realisasi">Realisasi Anggaran Per PIC</label>
                            </div>
                            <div class="col-md-10 col-12 mb-md-3 mb-2">
                                <input id="realisasi" type="text" class="form-control w-100" disabled>
                            </div>

                            <div class="col-md-2 col-12">
                                <label for="sisa">Sisa Anggaran Total Dalnis</label>
                            </div>
                            <div class="col-md-10 col-12 mb-md-3 mb-2">
                                <input id="sisa" type="text" class="form-control w-100" disabled>
                            </div>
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
                                            Date</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Kegiatan</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Lokasi</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Anggaran</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Realisasi</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Cara Bayar</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Dok Undangan</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Dok ST</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Note</th>
                                        <th class="text-uppercase text-secondary text-center text-xxs opacity-7 px-0">
                                            Penyelesaian Keuangan
                                        </th>
                                        <th class="text-uppercase text-secondary text-center text-xxs opacity-7 px-0">KPPN
                                            SP2D
                                        </th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    @can('monitoring-kegiatan')
                        @include('monitoring-anggaran._modal-form')
                    @endcan
                    @include('layouts._modal_delete')
                </div>
            </div>
        </div>
    </main>
@endsection
