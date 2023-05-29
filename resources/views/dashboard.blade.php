@extends('layouts.user_type.auth')

@push('metas')
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
@endpush

@push('styles')
    {{-- <link rel="stylesheet" href="{{ asset('assets/plugins/swiper/swiper-bundle.min.css') }}"> --}}
    <style>
        .slider-container {
            position: relative;
            height: 100px;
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
            background: #fff;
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
    </script>
@endpush

@section('content')
    <div class="row mt-4">
        <div class="col-lg-12 mb-4">
            <div class="card z-index-2">
                <div class="card-body p-3">
                    <h5 class="mb-0"> PENYERAPAN ANGGARAN INSPEKTORAT UTAMA </h5>
                    <div class="row align-items-center">
                        <div class="col-md-11 col-9">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-label="Basic example" style="width: 50%"
                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-md-1 col-3 text-center">
                            <span class="badge bg-primary">20%</span>
                        </div>
                    </div>
                    <div class="row text-sm">
                        <div class="col-md-4 col-12 mb-2 text-center">
                            <b>Total Anggaran</b><br />
                            100.000.000
                        </div>
                        <div class="col-md-4 col-12 mb-2 text-center">
                            <b>Realisasi</b><br />
                            30.000.000
                        </div>
                        <div class="col-md-4 col-12 mb-2 text-center">
                            <b>Sisa</b><br />
                            70.000.000
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12 mb-4">
            <div class="card z-index-2">
                <div class="card-body p-3">
                    <h6 class="ms-2 mb-0"> Active Users </h6>
                    <div class="row align-items-center">
                        <div class="col-md-10 col-9">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-label="Basic example" style="width: 50%"
                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-md-2 col-3 text-center">
                            <span class="badge bg-primary">20%</span>
                        </div>
                    </div>
                    <div class="text-sm">
                        <b>Sisa</b>: 60.000.000
                    </div>
                </div>
            </div>
        </div>

        {{-- Addtional --}}
        <div class="col-md-6 col-12 mb-4">
            <div class="card z-index-2">
                <div class="card-body p-3">
                    <h6 class="ms-2 mb-0"> Active Users </h6>
                    <div class="row align-items-center">
                        <div class="col-md-10 col-9">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-label="Basic example" style="width: 50%"
                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-md-2 col-3 text-center">
                            <span class="badge bg-primary">20%</span>
                        </div>
                    </div>
                    <div class="text-sm">
                        <b>Sisa</b>: 60.000.000
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12 mb-4">
            <div class="card z-index-2">
                <div class="card-body p-3">
                    <h6 class="ms-2 mb-0"> Active Users </h6>
                    <div class="row align-items-center">
                        <div class="col-md-10 col-9">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-label="Basic example" style="width: 50%"
                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-md-2 col-3 text-center">
                            <span class="badge bg-primary">20%</span>
                        </div>
                    </div>
                    <div class="text-sm">
                        <b>Sisa</b>: 60.000.000
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12 mb-4">
            <div class="card z-index-2">
                <div class="card-body p-3">
                    <h6 class="ms-2 mb-0"> Active Users </h6>
                    <div class="row align-items-center">
                        <div class="col-md-10 col-9">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-label="Basic example" style="width: 50%"
                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-md-2 col-3 text-center">
                            <span class="badge bg-primary">20%</span>
                        </div>
                    </div>
                    <div class="text-sm">
                        <b>Sisa</b>: 60.000.000
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-2">
            <div class="card h-100">
                <div class="card-body p-3">
                    <h6 class="ms-2 mb-0"> Laporan Kegiatan </h6>
                    <p class="mb-3 text-center text-sm">Belum Diupload</p>
                    <h2 class="text-center">
                        {{ $dokumen }}
                    </h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-10">
            <div class="card z-index-2">
                <div class="card-body p-3">
                    <h5 class="ms-2 mb-3"> Yang Dinas Hari Ini </h5>
                    <div class="slider-container ailgn-items-center">
                        @if (count($dinas) >= 1)
                            <swiper-container class="mySwiper" init="false">
                                @foreach ($dinas as $value)
                                    @foreach ($value->users as $user)
                                        <swiper-slide class="px-2 border">
                                            <span class="font-weight-bold">{{ $user->user->name ?? '-' }}</span>
                                            <span class="text-sm">{{ $value->kegiatan }}</span>
                                            <span class="text-sm">{{ $value->lokasi }}</span>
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
        </div>
    </div>
@endsection
