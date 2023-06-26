@extends('layouts.user_type.auth')

@section('content')
    <main class="main-content">
        <div class="row">
            <div class="col-12">
                <div class="card mx-4 mb-4">
                    <div class="pb-0 card-header">
                        <div class="flex-row d-flex justify-content-start gap-3">
                            @can('form-monitoring')
                                <button onclick="openModal({action: '{{ route('monitoring-st-operators.store') }}'})"
                                    class="btn btn-sm btn-form-modal bg-gradient-primary text-nowrap">
                                    <span class="fa fa-plus"></span> Tambah Data
                                </button>
                            @endcan
                            <button data-bs-toggle="modal" data-bs-target="#filterModal"
                                class="btn text-nowrap btn-sm bg-secondary text-white">
                                <span class="fa fa-list"></span>
                                Filter
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="calendar" class="datatable"></div>
                        </div>
                    </div>

                    @include('monitoring_st_operators._modal-form')
                    @include('layouts._modal_delete')
                    @include('monitoring_st_operators._modal-filter')
                </div>
            </div>
        </div>
    </main>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/fullcalendar/fullcalendar.min.css') }}">
    <style>
        .fc a {
            cursor: pointer
        }

        .fc-daygrid-body.fc-daygrid-body-unbalanced,
        .fc-scrollgrid-sync-table {
            width: 100% !important;
        }

        .fc-daygrid-event.fc-daygrid-block-event.fc-h-event.fc-event.fc-event-start.fc-event-end {
            padding-left: 10px;
            padding-right: 10px;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/plugins/fullcalendar/fullcalendar.min.js') }}"></script>
    <script>
        var date = new Date()
        var d = date.getDate(),
            m = date.getMonth(),
            y = date.getFullYear()

        const calEl = document.getElementById('calendar')
        let cal = new FullCalendar.Calendar(calEl, {
            themeSystem: 'bootstrap',
            width: 400,
            displayEventTime: false,
            eventSources: [{
                url: `{{ route('datatable.monitoring-st-operators') }}`,
                method: 'GET',
                failure: function() {
                    alert('Gagal memuat data acara!')
                }
            }],
            loading: function(bool) {
                if (bool) {
                    Swal.fire({
                        title: 'Fetching data from server!',
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    })
                } else {
                    Swal.close()
                }
            },
            eventClick: function(info) {
                info.jsEvent.preventDefault()
                openModal(info.event.extendedProps)
            },
        })
        cal.render()

        socket.on('monitoring_st_operators.refresh', function() {
            cal.refetchEvents()
        })

        socket.on('hari-libur.refresh', function() {
            cal.refetchEvents()
        })

        const onFilter = (user_id) => {
            cal = new FullCalendar.Calendar(calEl, {
                themeSystem: 'bootstrap',
                width: 400,
                displayEventTime: false,
                eventSources: [{
                    url: `{{ route('datatable.monitoring-st-operators') }}?user_id=${user_id}`,
                    method: 'GET',
                    failure: function() {
                        alert('Gagal memuat data acara!')
                    }
                }],
                loading: function(bool) {
                    if (bool) {
                        Swal.fire({
                            title: 'Fetching data from server!',
                            didOpen: () => {
                                Swal.showLoading()
                            }
                        })
                    } else {
                        Swal.close()
                    }
                },
                eventClick: function(info) {
                    info.jsEvent.preventDefault()
                    openModal(info.event.extendedProps)
                },
            })
            cal.render()
        }
    </script>
@endpush
