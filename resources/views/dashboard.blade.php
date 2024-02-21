@extends('layouts.user_type.auth')

@push('metas')
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <meta name="csrf_token" content="{{ csrf_token() }}">
@endpush

@push('styles')
    {{-- <link rel="stylesheet" href="{{ asset('assets/plugins/swiper/swiper-bundle.min.css') }}"> --}}
    <style>
        .slider-container {
            position: relative;
            min-height: 150px;
            font-family: Helvetica Neue, Helvetica, Arial, sans-serif;
            font-size: 14px;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .dinas-notfound {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .dinas-notfound img {
            height: 75px;
        }

        swiper-container {
            width: 100%;
            height: 100%;
        }

        swiper-slide {
            font-size: 18px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/plugins/swiper/swiper-element-bundle.min.js') }}"></script>
    <script>
        const swiperEl = document.querySelector('swiper-container')
        if (swiperEl) {
            Object.assign(swiperEl, {
                slidesPerView: 1,
                pagination: {
                    clickable: true,
                },
                breakpoints: {
                    "@0.00": {
                        slidesPerView: 1,
                        spaceBetween: 10,
                    },
                    "@1.00": {
                        slidesPerView: 2,
                        spaceBetween: 40,
                    },
                },
            });

            swiperEl.initialize();
        }

        const loadData = (month, year) => {
            const token = $('[name="csrf_token"]').attr('content')
            console.log(token)
            $.ajax({
                url: `{{ route('dashboard.data') }}`,
                method: 'POST',
                data: {
                    _token: token,
                    month,
                    year,
                },
                success: function(data) {
                    const penyerapan = data.anggaran_keseluruhan?.anggaran ? data.realisasi / data
                        .anggaran_keseluruhan?.anggaran : 1
                    $('#penyerapan_anggaran_utama .progress-bar').css('width', Math.ceil(penyerapan * 100) +
                        "%")
                    $('#penyerapan_anggaran_utama .progress-bar').attr("aria-valuenow", Math.ceil(
                        penyerapan * 100))
                    $('#penyerapan_anggaran_utama .amount-text').html(Math.ceil(penyerapan * 100) + "%")
                    $('#penyerapan_anggaran_utama #total-anggaran').html(formatCurrency(data
                        .anggaran_keseluruhan?.anggaran || 0))
                    $('#penyerapan_anggaran_utama #realisasi').html(formatCurrency(data
                        .realisasi || 0))
                    $('#penyerapan_anggaran_utama #sisa').html(formatCurrency((data.anggaran_keseluruhan
                        ?.anggaran || 0) - (data.realisasi || 0)))

                    const tim_anggaran = data.tim_anggaran.reduce((val, tim) => {
                        const divider = tim.anggaran[0]?.anggaran || 0;
                        let value = 0,
                            rest = divider;

                        tim.monitoring_anggaran.map(monitoring => {
                            value += parseInt(monitoring.realisasi || 0);
                        })

                        rest -= value;
                        return val + `<div class="col-md-6 col-12 mb-4">
                            <div class="card z-index-2">
                                <div class="card-body p-3">
                                    <h6 class="ms-2 mb-0"> ${tim.name} </h6>
                                    <div class="row align-items-center">
                                        <div class="col-md-10 col-9">
                                            <div class="progress">
                                                <div class="progress-bar" role="progressbar" aria-label="Basic example"
                                                    style="width: ${divider == 0 ? 100 : Math.ceil(value / divider * 100)}%"
                                                    aria-valuenow="${divider == 0 ? 100 : Math.ceil(value / divider * 100)}"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-3 text-center">
                                            <span
                                                class="badge bg-primary">${divider == 0 ? 100 : Math.ceil(value / divider * 100)}%</span>
                                        </div>
                                    </div>
                                    <div class="text-sm">
                                        <b>Sisa</b>: ${formatCurrency(Math.ceil(rest))}
                                    </div>
                                </div>
                            </div>
                        </div>`
                    }, "")

                    $('#tim_anggaran').html(tim_anggaran)
                },
            })
        }

        $(document).ready(function() {
            const month = $('#bulan').val(),
                year = $('#tahun').val();
            loadData(month, year)
        })

        $('.btn-filter').on('click', function() {
            const month = $('#bulan').val(),
                year = $('#tahun').val();
            loadData(month, year)
        })
    </script>
@endpush

@section('content')
    <div class="d-flex align-items-center gap-2 filter-form">
        <label for="bulan">Bulan</label>
        <select name="bulan" id="bulan" class="form-select">
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}"{{ $i == date('n') ? ' selected' : '' }}>
                    {{ date('F', strtotime("2001-{$i}-01")) }}</option>
            @endfor
        </select>
        <label for="tahun">Tahun</label>
        <select name="tahun" id="tahun" class="form-select">
            @for ($i = date('Y') - 5; $i <= date('Y'); $i++)
                <option value="{{ $i }}"{{ $i == date('Y') ? ' selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
        <button type="button" class="btn btn-primary mb-0 btn-filter"> Filter</button>
    </div>
    <div class="row mt-4 mb-0">
        <div class="col-lg-12 mb-4">
            <div class="card z-index-2">
                <div id="penyerapan_anggaran_utama" class="card-body p-3">
                    <h5 class="mb-0"> PENYERAPAN ANGGARAN INSPEKTORAT UTAMA </h5>
                    <div class="row align-items-center">
                        <div class="col-md-11 col-9">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-label="Basic example" style="width: 0%"
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-md-1 col-3 text-center">
                            <span class="badge bg-primary amount-text">0%</span>
                        </div>
                    </div>
                    <div class="row text-sm">
                        <div class="col-md-4 col-12 mb-2 text-center">
                            <b>Total Anggaran</b><br />
                            <span id="total-anggaran">0</span>
                        </div>
                        <div class="col-md-4 col-12 mb-2 text-center">
                            <b>Realisasi</b><br />
                            <span id="realisasi">0</span>
                        </div>
                        <div class="col-md-4 col-12 mb-2 text-center">
                            <b>Sisa</b><br />
                            <span id="sisa">0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="tim_anggaran" class="row mt-0">
    </div>

    <div class="row mb-5">
        <div class="col-12 col-md-2 pb-5">
            <div class="card h-100">
                <div class="card-body p-3 d-flex flex-column">
                    <div>
                        <h6 class="ms-2 mb-0 text-center"> Persentase Rekom Selesai </h6>
                    </div>
                    <div class="flex-grow-1 d-flex align-items-center justify-content-center">
                        <h2>{{ (($persentaseRekom->tl_s ?? 0) / ($persentaseRekom->rekom ?? 1)) * 100 }}%</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-2 pb-5">
            <div class="card h-100">
                <div class="card-body p-3 d-flex flex-column">
                    <div>
                        <h6 class="ms-2 mb-0"> Laporan Kegiatan </h6>
                        <p class="mb-3 text-center text-sm">Belum Diupload</p>
                    </div>
                    <div class="flex-grow-1 d-flex align-items-center justify-content-center">
                        <h2>{{ $dokumen }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 d-flex flex-column">
            <h5 class="ps-2 pb-3"> Yang Dinas Hari Ini </h5>
            <div class="slider-container ailgn-items-center flex-grow-1 h-100 py-2">
                @if (count($dinas) >= 1)
                    <swiper-container class="mySwiper" init="false">
                        @foreach ($dinas as $value)
                            @foreach ($value->users as $user)
                                <swiper-slide class="px-2 pb-5 pt-2">
                                    <div class="card shadow-sm">
                                        <div class="card-body d-flex flex-column">
                                            <span class="font-weight-bold">{{ $user->user->name ?? '-' }}</span>
                                            <span class="text-sm">{{ $value->kegiatan }}</span>
                                            <span class="text-sm">{{ $value->lokasi }}</span>
                                        </div>
                                    </div>
                                </swiper-slide>
                            @endforeach
                        @endforeach
                    </swiper-container>
                @else
                    <div class="dinas-notfound">
                        <img class="img-dinas-notfound" src="{{ asset('assets/img/search-not-found.png') }}"
                            alt="Not Found">
                        <h6>Not Found</h6>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
