@extends('layouts.user_type.auth')

@push('scripts')
    <script>
        socket.on('monitoring-tindak-lanjut.refresh', function() {
            location.reload();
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
                                            class="px-2 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            No</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-2">
                                            K/L Provinsi Tahun</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-2">
                                            Temuan</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-2">
                                            Rekom</th>
                                        <th colspan="4"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-2">
                                            STATUS TL</th>
                                        <th colspan="3"
                                            class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-2">
                                            Nilai (RP)</th>
                                        <th rowspan="2"
                                            class="text-uppercase text-center text-secondary text-center text-xxs opacity-7 px-2">
                                            Aksi
                                        </th>
                                    </tr>
                                    <tr>
                                        <th
                                            class="px-2 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            S</th>
                                        <th
                                            class="px-2 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            BS</th>
                                        <th
                                            class="px-2 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            BD</th>
                                        <th
                                            class="px-2 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            TPTD</th>
                                        <th
                                            class="px-2 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Jumlah</th>
                                        <th
                                            class="px-2 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Setor</th>
                                        <th
                                            class="px-2 text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 px-0">
                                            Sisa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $temuan = 0;
                                        $rekom = 0;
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
                                            $temuan += $monitoring->temuan ?? 0;
                                            $rekom += $monitoring->rekom ?? 0;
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
                                            <td class="text-center">{{ $monitoring->temuan }}</td>
                                            <td class="text-center">{{ $monitoring->rekom }}</td>
                                            <td class="text-center">{{ $monitoring->status_tl_s }}</td>
                                            <td class="text-center">{{ $monitoring->status_tl_bs }}</td>
                                            <td class="text-center">{{ $monitoring->status_tl_bd }}</td>
                                            <td class="text-center">{{ $monitoring->status_tl_tptd }}</td>
                                            <td class="text-center">{{ number_format($monitoring->jumlah, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">{{ number_format($monitoring->setor, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">
                                                {{ number_format($monitoring->jumlah - $monitoring->setor, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    @php
                                                        $unitId = '';
                                                        if (!empty($monitoring->unit_kerja_id)) {
                                                            $unitId = 'unit_kerja_id:' . $monitoring->unit_kerja->id;
                                                        } elseif (!empty($monitoring->unit_province_id)) {
                                                            $unitId = 'unit_province_id:' . $monitoring->unit_province->id;
                                                        }
                                                    @endphp
                                                    <a href="#" class="text-warning btn-form-modal"
                                                        data-action="{{ route('monitoring-tindak-lanjuts.update', $monitoring->id) }}"
                                                        data-id="{{ $monitoring->id }}" data-unit_id="{{ $unitId }}"
                                                        data-name="{{ $monitoring->unit_kerja->name ?? ($monitoring->unit_province->name ?? '') }}"
                                                        data-temuan="{{ $monitoring->temuan }}"
                                                        data-rekom="{{ $monitoring->rekom }}"
                                                        data-status_tl_s="{{ $monitoring->status_tl_s }}"
                                                        data-status_tl_bs="{{ $monitoring->status_tl_bs }}"
                                                        data-status_tl_bd="{{ $monitoring->status_tl_bd }}"
                                                        data-status_tl_tptd="{{ $monitoring->status_tl_tptd }}"
                                                        data-jumlah="{{ $monitoring->jumlah }}"
                                                        data-setor="{{ $monitoring->setor }}" data-toggle="tooltip"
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
                                            <td class="text-center" colspan="2">TOTAL</td>
                                            <td class="text-center">{{ $temuan }}</td>
                                            <td class="text-center">{{ $rekom }}</td>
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
                                            <td class="text-center"></td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                    @include('monitoring-tindak-lanjut._modal-form')
                    @include('layouts._modal_delete')
                </div>
            </div>
        </div>
    </main>
@endsection
