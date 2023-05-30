@push('metas')
    <meta name="csrf_token" content="{{ csrf_token() }}">
@endpush

@push('styles')
    <link rel="stylesheet" href="../assets/plugins/select2/select2.min.css" />
    <link rel="stylesheet" href="../assets/plugins/select2/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="../assets/plugins/select2/select2-custom.css" />
@endpush

@push('scripts')
    <script src="../assets/plugins/select2/select2.min.js"></script>
    <script>
        $(document).on('click', '.btn-form-modal', function(event) {
            const monitoringSTOperatorId = $(this).data('monitoring_s_t_operator_id') || "";
            const monitoringSTOperatorNoST = $(this).data('monitoring_s_t_operator_no_st') || "";
            const timAnggaranId = $(this).data('tim_anggaran_id') || "";
            const timAnggaranNama = $(this).data('tim_anggaran_nama') || "";
            const nomorAkunId = $(this).data('nomor_akun_id') || "";
            const nomorAkunNomor = $(this).data('nomor_akun_nomor') || "";
            const nomorAkunKeterangan = $(this).data('nomor_akun_keterangan') || "";
            const caraBayarId = $(this).data('cara_bayar_id') || "";
            const caraBayarNama = $(this).data('cara_bayar_nama') || "";
            const anggaran = $(this).data('anggaran') || "";
            const realisasi = $(this).data('realisasi') || "";
            const type = $(this).data('type') || "";
            const start_date = $(this).data('start_date') || "";
            const end_date = $(this).data('end_date') || "";
            const kegiatan = $(this).data('kegiatan') || "";
            const lokasi = $(this).data('lokasi') || "";
            const note = $(this).data('note') || "";
            const action = $(this).data('action') || "";

            let date_start = start_date ? convertMysqlDateToDateID(start_date) : ''
            let date_end = end_date ? convertMysqlDateToDateID(end_date) : ''

            $('#anggaran').val(anggaran).change();
            $('#realisasi').val(realisasi).change();
            $('#monitoring_s_t_operator_id').html(
                `<option value="${monitoringSTOperatorId}" selected>${monitoringSTOperatorNoST} - ${kegiatan}</option>`
            );
            $('#tim_anggaran_id').html(`<option value="${timAnggaranId}" selected>${timAnggaranNama}</option>`);
            $('#nomor_akun_id').html(
                `<option value="${nomorAkunId}" selected>${nomorAkunNomor} - ${nomorAkunKeterangan}</option>`);
            $('#cara_bayar_id').html(
                `<option value="${caraBayarId}" selected>${caraBayarNama}</option>`);
            $('#form-modal').attr('action', action);
            $('#date').val(`${date_start} - ${date_end}`)
            $('#lokasi').val(lokasi)
            $('#kegiatan').val(kegiatan)
            $('#note').val(note)
            $('#type').val(type).change();

            if (monitoringSTOperatorId != '') {
                $('#form-modal input[name="_method"]').val('PUT')
            } else {
                $('#form-modal input[name="_method"]').val('POST')
            }

            const formModal = new bootstrap.Modal('#formModal', {
                keyboard: false,
                show: true
            }).show()
        });

        $('.monitoring_s_t_operator_id_select2').select2({
            placeholder: 'No ST',
            dropdownParent: $('.modal'),
            ajax: {
                url: '{{ route('api.monitoring-st-operators') }}',
                dataType: 'json'
                // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
            }
        }).on('select2:select', function(e) {
            var end_date = e.params.data['data-end_date']
            var start_date = e.params.data['data-start_date']
            var lokasi = e.params.data['data-lokasi']
            var kegiatan = e.params.data['data-kegiatan']

            let date_start = convertMysqlDateToDateID(start_date)
            let date_end = convertMysqlDateToDateID(end_date)

            $('#date').val(`${date_start} - ${date_end}`)
            $('#lokasi').val(lokasi)
            $('#kegiatan').val(kegiatan)
        })
        $('.nomor_akun_id_select2').select2({
            placeholder: 'No ST',
            dropdownParent: $('.modal'),
            ajax: {
                url: '{{ route('api.nomor-akun') }}',
                dataType: 'json'
                // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
            }
        })
        $('.tim_anggaran_id_select2').select2({
            placeholder: 'No ST',
            dropdownParent: $('.modal'),
            ajax: {
                url: '{{ route('api.tim-anggaran') }}',
                dataType: 'json'
                // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
            }
        })
        $('.cara_bayar_id_select2').select2({
            placeholder: 'No ST',
            dropdownParent: $('.modal'),
            ajax: {
                url: '{{ route('api.cara-bayar') }}',
                dataType: 'json'
                // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
            }
        })
        $('.type_select2').select2({
            placeholder: 'Jenis ST',
            dropdownParent: $('.modal'),
        })

        $('#type').on('change', function() {
            const value = $(this).val()

            if (value === '{{ \App\Models\MonitoringAnggaran::TYPE['ANGGARAN'] }}') {
                $('.type_anggaran').removeClass('d-none')
            } else {
                $('#note').val("")
                $('#anggaran').val("")
                $('#realisasi').val("")
                $('#nomor_akun_id').html("<option value='' selected></option>").change()
                $('#cara_bayar_id').html("<option value='' selected></option>").change()
                $('.type_anggaran').addClass('d-none')
            }
        })
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" id="formModal" role="dialog" aria-labelledby="formModalID" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Monitoring Anggaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal" action="" method="POST" data-socket-name="monitoring-anggaran">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <label for="monitoring_s_t_operator_id">No ST</label>
                            <select name="monitoring_s_t_operator_id" id="monitoring_s_t_operator_id"
                                class="form-control w-100 monitoring_s_t_operator_id_select2">
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="date">Tanggal ST</label>
                            <input type="text" id="date" class="form-control" disabled>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="kegiatan">Kegiatan</label>
                            <input type="text" id="kegiatan" class="form-control" disabled>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="lokasi">Lokasi</label>
                            <input type="text" id="lokasi" class="form-control" disabled>
                        </div>

                        <div class="col-md-6 col-12">
                            <label for="type">Jenis ST</label>
                            <select name="type" id="type" class="form-control w-100 type_select2">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="{{ \App\Models\MonitoringAnggaran::TYPE['ANGGARAN'] }}">
                                    {{ \App\Models\MonitoringAnggaran::TYPE['ANGGARAN'] }}</option>
                                <option value="{{ \App\Models\MonitoringAnggaran::TYPE['NON ANGGARAN'] }}">
                                    {{ \App\Models\MonitoringAnggaran::TYPE['NON ANGGARAN'] }}</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="tim_anggaran_id">PIC Anggaran</label>
                            <select name="tim_anggaran_id" id="tim_anggaran_id"
                                class="form-control w-100 tim_anggaran_id_select2">
                            </select>
                        </div>
                        <div class="col-md-6 col-12 type_anggaran">
                            <label for="nomor_akun_id">No Akun</label>
                            <select name="nomor_akun_id" id="nomor_akun_id"
                                class="form-control w-100 nomor_akun_id_select2">
                            </select>
                        </div>
                        <div class="col-md-6 col-12 type_anggaran">
                            <label for="anggaran">Anggaran Kegiatan</label>
                            <input type="number" name="anggaran" id="anggaran" class="form-control">
                        </div>
                        <div class="col-md-6 col-12 type_anggaran">
                            <label for="realisasi">Realisasi</label>
                            <input type="number" name="realisasi" id="realisasi" class="form-control">
                        </div>
                        <div class="col-md-6 col-12 type_anggaran">
                            <label for="cara_bayar_id">Cara Bayar</label>
                            <select name="cara_bayar_id" id="cara_bayar_id"
                                class="form-control w-100 cara_bayar_id_select2">
                            </select>
                        </div>
                        <div class="col-md-12 type_anggaran">
                            <label for="note">Note Keuangan</label>
                            <textarea name="note" id="note" class="form-control"></textarea>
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
