@push('metas')
    <meta name="csrf_token" content="{{ csrf_token() }}">
@endpush

@push('scripts')
    <script>
        $(document).on('click', '.btn-form-modal', function(event) {
            const monitoringSTOperatorId = $(this).data('monitoring_s_t_operator_id') || "",
                monitoringSTOperatorNoST = $(this).data('monitoring_s_t_operator_no_st') || "",
                timAnggaranId = $(this).data('tim_anggaran_id') || "",
                timAnggaranNama = $(this).data('tim_anggaran_nama') || "",
                start_date = $(this).data('start_date') || "",
                end_date = $(this).data('end_date') || "",
                kegiatan = $(this).data('kegiatan') || "",
                lokasi = $(this).data('lokasi') || "",
                action = $(this).data('action') || "",
                file_kegiatan = $(this).data('file_kegiatan') || "",
                file_kegiatan_link = `{{ asset('storage/file_kegiatan') }}`,
                file_rahasia = $(this).data('file_rahasia') || "",
                file_rahasia_link = `{{ asset('storage/file_rahasia') }}`,
                date_start = start_date ? convertMysqlDateToDateID(start_date) : '',
                date_end = end_date ? convertMysqlDateToDateID(end_date) : ''

            $('#monitoring_s_t_operator_id').html(
                `<option value="${monitoringSTOperatorId}" selected>${monitoringSTOperatorNoST} - ${kegiatan}</option>`
            );
            $('#tim_anggaran_id').html(`<option value="${timAnggaranId}" selected>${timAnggaranNama}</option>`);
            $('#form-modal').attr('action', action);
            $('#start_date').val(`${date_start}`)
            $('#end_date').val(`${date_end}`)
            $('#lokasi').val(lokasi)
            $('#kegiatan').val(kegiatan)
            $('.attachment_file_kegiatan').remove()
            $('.attachment_file_rahasia').remove()

            if (file_kegiatan) {
                $('#file_kegiatan_layout').append(`<a href="${file_kegiatan_link}/${file_kegiatan}" target="_blank" class="attachment_file_kegiatan btn btn-sm btn-primary">
                    <span class="fa fa-download"></span>
                </a>`)
            }
            if (file_rahasia) {
                $('#file_rahasia_layout').append(`<a href="${file_rahasia_link}/${file_rahasia}" target="_blank" class="attachment_file_rahasia btn btn-sm btn-primary">
                    <span class="fa fa-download"></span>
                </a>`)
            }

            if (monitoringSTOperatorId != '') {
                $('#form-modal input[name="_method"]').val('PUT')
                $('.tim_anggaran_id_select2').select2({
                    dropdownParent: $('#formModal'),
                    readonly: true
                });
                $('.monitoring_s_t_operator_id_select2').select2({
                    dropdownParent: $('#formModal'),
                    readonly: true
                });
            } else {
                $('#form-modal input[name="_method"]').val('POST')
                $('.monitoring_s_t_operator_id_select2').select2({
                    placeholder: 'No ST',
                    dropdownParent: $('#formModal'),
                    ajax: {
                        url: '{{ route('api.monitoring-st-operators') }}?is_without_kegiatan=1',
                        dataType: 'json',
                        // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
                    }
                }).on('select2:select', function(e) {
                    const end_date = e.params.data['data-end_date'],
                        start_date = e.params.data['data-start_date'],
                        lokasi = e.params.data['data-lokasi'],
                        kegiatan = e.params.data['data-kegiatan'],
                        date_start = convertMysqlDateToDateID(start_date),
                        date_end = convertMysqlDateToDateID(end_date)

                    $('#start_date').val(`${date_start}`)
                    $('#end_date').val(`${date_end}`)
                    $('#lokasi').val(lokasi)
                    $('#kegiatan').val(kegiatan)
                })
                $('.tim_anggaran_id_select2').select2({
                    placeholder: 'PIC',
                    dropdownParent: $('#formModal'),
                    ajax: {
                        url: '{{ route('api.tim-anggaran') }}',
                        dataType: 'json'
                        // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
                    }
                })
            }

            const formModal = new bootstrap.Modal('#formModal', {
                keyboard: false,
                show: true
            }).show()
        });
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" id="formModal" role="dialog" aria-labelledby="formModalID" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Monitoring Kegiatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal" action="" method="POST" data-socket-name="monitoring-kegiatan">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <label for="tim_anggaran_id">PIC</label>
                            <select name="tim_anggaran_id" id="tim_anggaran_id"
                                class="form-control w-100 tim_anggaran_id_select2">
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="monitoring_s_t_operator_id">No ST</label>
                            <select name="monitoring_s_t_operator_id" id="monitoring_s_t_operator_id"
                                class="form-control w-100 monitoring_s_t_operator_id_select2">
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="start_date">Tanggal Mulai</label>
                            <input type="text" id="start_date" class="form-control" disabled>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="end_date">Tanggal Selesai</label>
                            <input type="text" id="end_date" class="form-control" disabled>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="kegiatan">Kegiatan</label>
                            <input type="text" id="kegiatan" class="form-control" disabled>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="lokasi">Lokasi</label>
                            <input type="text" id="lokasi" class="form-control" disabled>
                        </div>
                        <div class="col-6">
                            <label for="file_kegiatan">File Kegiatan</label><br>
                            <div id="file_kegiatan_layout" class="d-flex">
                                <input type="file" name="file_kegiatan" id="file_kegiatan"
                                    accept="image/*,application/pdf">
                            </div>
                        </div>
                        <div class="col-6">
                            <label for="file_rahasia"><span class="fa fa-lock"></span> File Kegiatan Rahasia</label><br>
                            <div id="file_rahasia_layout" class="d-flex">
                                <input type="file" name="file_rahasia" id="file_rahasia"
                                    accept="image/*,application/pdf">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-bs-dismiss="modal" class="btn btn-secondary"
                        data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-submit">{{ __('form.submit') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
