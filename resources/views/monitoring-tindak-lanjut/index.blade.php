@extends('layouts.user_type.auth')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatable-new/datatables.min.css') }}">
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
                                <h5>Data Monitoring Tindak Lanjut</h5>
                            </div>
                            <button data-action="{{ route('monitoring-tindak-lanjuts.store') }}"
                                class="btn btn-sm btn-form-modal bg-gradient-primary">
                                <span class="fa fa-plus"></span> Tambah Data
                            </button>
                        </div>
                    </div>
                    <div class="card-body pb-2 pb-3">
                        <div class="table-responsive">
                            <table class="table table-bordered align-items-center mb-0 text-sm datatable">
                                <thead class="bg-dark">
                                    <tr>
                                        <th rowspan="2"
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            No</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2 pe-4">
                                            K/L Provinsi Tahun</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2 pe-4">
                                            Anggaran</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2 pe-4">
                                            Tahun</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2 pe-4">
                                            Temuan</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2 pe-4">
                                            Rekom</th>
                                        <th colspan="4"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2 pe-4">
                                            STATUS TL</th>
                                        <th colspan="3"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2 pe-4">
                                            Nilai (RP)</th>
                                        <th rowspan="2"
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Catatan</th>
                                        <th rowspan="2"
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Link LHA</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-center text-xxs opacity-7 ps-2 pe-4">
                                            Aksi
                                        </th>
                                    </tr>
                                    <tr>
                                        <th
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            S</th>
                                        <th
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            BS</th>
                                        <th
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            BD</th>
                                        <th
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            TPTD</th>
                                        <th
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Jumlah</th>
                                        <th
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Setor</th>
                                        <th
                                            class="ps-2 pe-4 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Sisa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $status_tl_s = 0;
                                        $status_tl_bs = 0;
                                        $status_tl_bd = 0;
                                        $status_tl_tptd = 0;
                                        $jumlah = 0;
                                        $setor = 0;
                                        $sisa = 0;
                                    @endphp
                                    @forelse ($monitorings as $key => $monitoring)
                                        @php
                                            $status_tl_s += $monitoring->status_tl_s ?? 0;
                                            $status_tl_bs += $monitoring->status_tl_bs ?? 0;
                                            $status_tl_bd += $monitoring->status_tl_bd ?? 0;
                                            $status_tl_tptd += $monitoring->status_tl_tptd ?? 0;
                                            $jumlah += $monitoring->jumlah ?? 0;
                                            $setor += $monitoring->setor ?? 0;
                                            $sisa += $monitoring->jumlah - $monitoring->setor ?? 0;
                                        @endphp
                                        <tr>
                                            <td class="text-center">{{ $key + 1 }}</td>
                                            <td class="text-center">
                                                {{ $monitoring->unit_kerja->name ?? ($monitoring->unit_province->name ?? '') }}
                                            </td>
                                            <td class="text-center">{{ $monitoring->anggaran }}</td>
                                            <td class="text-center">{{ $monitoring->tahun_anggaran }}</td>
                                            <td class="text-center btn-explain" data-title="Temuan"
                                                data-text="{{ str_replace("'", '"', nl2br($monitoring->temuan)) }}">
                                                {{ $monitoring->temuan }}
                                            </td>
                                            <td class="text-center btn-explain" data-title="Rekom"
                                                data-text="{{ str_replace("'", '"', nl2br($monitoring->rekom)) }}">
                                                {{ $monitoring->rekom }}
                                            </td>
                                            <td class="text-center">{{ $monitoring->status_tl_s }}</td>
                                            <td class="text-center">{{ $monitoring->status_tl_bs }}</td>
                                            <td class="text-center">{{ $monitoring->status_tl_bd }}</td>
                                            <td class="text-center">{{ $monitoring->status_tl_tptd }}</td>
                                            <td class="text-center">{{ $monitoring->jumlah }}
                                            </td>
                                            <td class="text-center">{{ $monitoring->setor }}
                                            </td>
                                            <td class="text-center">
                                                {{ $monitoring->jumlah - $monitoring->setor }}
                                            </td>
                                            <td class="text-center btn-explain" data-title="Catatan"
                                                data-text="{{ str_replace("'", '"', nl2br($monitoring->catatan)) }}">
                                                {{ str_replace("'", '"', nl2br($monitoring->catatan)) }}
                                            </td>
                                            <td class="text-center">
                                                <a target="_blank" href="{{ $monitoring->link_lha }}" class="text-primary">
                                                    {{ $monitoring->link_lha }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    @php
                                                        $unitId = '';
                                                        if (!empty($monitoring->unit_kerja_id)) {
                                                            $unitId = 'unit_kerja_id:' . $monitoring->unit_kerja->id;
                                                        } elseif (!empty($monitoring->unit_province_id)) {
                                                            $unitId =
                                                                'unit_province_id:' . $monitoring->unit_province->id;
                                                        }
                                                    @endphp
                                                    <a href="#" class="text-warning btn-form-modal"
                                                        data-action="{{ route('monitoring-tindak-lanjuts.update', $monitoring->id) }}"
                                                        data-id="{{ $monitoring->id }}" data-unit_id="{{ $unitId }}"
                                                        data-name="{{ $monitoring->unit_kerja->name ?? ($monitoring->unit_province->name ?? '') }}"
                                                        data-anggaran="{{ $monitoring->anggaran }}"
                                                        data-tahun_anggaran="{{ $monitoring->tahun_anggaran }}"
                                                        data-temuan="{{ $monitoring->temuan }}"
                                                        data-rekom="{{ $monitoring->rekom }}"
                                                        data-status_tl_s="{{ $monitoring->status_tl_s }}"
                                                        data-status_tl_bs="{{ $monitoring->status_tl_bs }}"
                                                        data-status_tl_bd="{{ $monitoring->status_tl_bd }}"
                                                        data-status_tl_tptd="{{ $monitoring->status_tl_tptd }}"
                                                        data-jumlah="{{ $monitoring->jumlah }}"
                                                        data-setor="{{ $monitoring->setor }}"
                                                        data-catatan="{{ $monitoring->catatan }}"
                                                        data-link_lha="{{ $monitoring->link_lha }}" data-toggle="tooltip"
                                                        data-original-title="Edit Monitoring Tindak Lanjut">
                                                        <span class="fas fa-edit"></span>
                                                    </a>&nbsp;&nbsp;&nbsp;
                                                    <a href="#" class="text-danger delete-action-button"
                                                        data-action="{{ route('monitoring-tindak-lanjuts.destroy', $monitoring->id) }}"
                                                        data-name="{{ $monitoring->name }}"
                                                        title="Hapus data monitoring-tindak-lanjuts"
                                                        data-socket-name="monitoring-tindak-lanjut" data-toggle="tooltip"
                                                        data-original-title="Delete Monitoring Tindak Lanjut">
                                                        <span class="fas fa-trash"></span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if (count($monitorings) >= 1)
                                    <tfoot class="bg-dark font-weight-bold">
                                        <tr>
                                            <td class="text-center" colspan="6">TOTAL</td>
                                            <td class="text-center">{{ $status_tl_s }}</td>
                                            <td class="text-center">{{ $status_tl_bs }}</td>
                                            <td class="text-center">{{ $status_tl_bd }}</td>
                                            <td class="text-center">{{ $status_tl_tptd }}</td>
                                            <td class="text-center">{{ number_format($jumlah, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">{{ number_format($setor, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">
                                                {{ number_format($sisa, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center" colspan="3"></td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                    @include('monitoring-tindak-lanjut._modal-form')
                    @include('monitoring-tindak-lanjut._modal-longtext')
                    @include('layouts._modal_delete')
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"
        integrity="sha384-VFQrHzqBh5qiJIU0uGU5CIW3+OWpdGGJM9LBnGbuIH2mkICcFZ7lPd/AAtI7SNf7" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"
        integrity="sha384-/RlQG9uf0M2vcTw3CX7fbqgbj/h8wKxw7C3zu9/GxcBPRKOEcESxaxufwRXqzq6n" crossorigin="anonymous">
    </script>
    <script src="https://cdn.datatables.net/v/bs5/jszip-3.10.1/dt-2.3.1/b-3.2.3/b-html5-3.2.3/datatables.min.js"
        integrity="sha384-EZbenqljWsOSyqzFMW5SjYYAMpZPN64Mswr1orhtoadhs9N/udQNhyJRcr+zJ6IP" crossorigin="anonymous">
    </script>

    <script>
        socket.on('monitoring-tindak-lanjut.refresh', function() {
            location.reload();
        })

        $('.datatable').DataTable({
            layout: {
                topStart: {
                    buttons: [
                        {
                            extend: 'excel',
                            title: 'Data Monitoring Tindak Lanjut'
                        }
                    ]
                }
            },
            columnDefs: [{
                    targets: [4, 5, 13, 14],
                    searchable: false,
                },
                {
                    targets: [4, 5, 13],
                    className: 'truncate',
                },
                {
                    targets: [2, 10, 11, 12],
                    render: $.fn.dataTable.render.number('.', ',', 2)
                }
            ],
            order: [
                [1, "asc"],
                [3, "asc"],
                [6, "asc"],
                [7, "asc"],
                [8, "asc"],
                [9, "asc"],
            ],
            createdRow: function(row) {
                $(row).find(".truncate").each(function() {
                    $(this).attr("title", this.innerText);
                });
            }
            // ordering: false,
        });
    </script>
@endpush
