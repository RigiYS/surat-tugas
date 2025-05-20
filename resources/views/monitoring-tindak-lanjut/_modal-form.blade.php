@push('metas')
    <meta name="csrf_token" content="{{ csrf_token() }}">
@endpush

@push('scripts')
    <script>
        $(document).on('click', '.btn-form-modal', function(event) {
            const id = $(this).data('id') || "";
            const unitId = $(this).data('unit_id') || "";
            const anggaran = $(this).data('anggaran') || "";
            const tahun_anggaran = $(this).data('tahun_anggaran') || "{{ date('Y') }}";
            const name = $(this).data('name') || "";
            const temuan = $(this).data('temuan') || "";
            const rekom = $(this).data('rekom') || "";
            const status_tl_s = $(this).data('status_tl_s') || "";
            const status_tl_bs = $(this).data('status_tl_bs') || "";
            const status_tl_bd = $(this).data('status_tl_bd') || "";
            const status_tl_tptd = $(this).data('status_tl_tptd') || "";
            const jumlah = $(this).data('jumlah') || "";
            const setor = $(this).data('setor') || "";
            const catatan = $(this).data('catatan') || "";
            const link_lha = $(this).data('link_lha') || "";
            const action = $(this).data('action') || "";

            $('.unit_select2').html(`<option value="${unitId}" selected>${name}</option>`).trigger('change');
            $('#anggaran').val(anggaran);
            $('#tahun_anggaran').val(tahun_anggaran);
            $('#name').val(name);
            $('#temuan').val(temuan);
            $('#rekom').val(rekom);
            $('#status_tl_s').val(status_tl_s);
            $('#status_tl_bs').val(status_tl_bs);
            $('#status_tl_bd').val(status_tl_bd);
            $('#status_tl_tptd').val(status_tl_tptd);
            $('#jumlah').autoNumeric('set', jumlah);
            $('#setor').autoNumeric('set', setor);
            $('#catatan').val(catatan);
            $('#link_lha').val(link_lha);
            $('#form-modal').attr('action', action);

            if (id != '') {
                $('#form-modal input[name="_method"]').val('PUT')
            } else {
                $('#form-modal input[name="_method"]').val('POST')
            }

            const formModal = new bootstrap.Modal('#formModal', {
                keyboard: false,
                show: true
            }).show()
        });

        $('.unit_select2').select2({
            placeholder: 'Pilih Unit',
            dropdownParent: $('#formModal'),
            ajax: {
                url: '{{ route('api.unit-kerja-province') }}',
                dataType: 'json',
                processResults: function(data) {
                    const results = data.results?.map(val => ({
                        id: (val.type + ":" + val.id),
                        text: val.text
                    }))
                    return {
                        results
                    };
                }
            }

        })
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" id="formModal" role="dialog" aria-labelledby="formModalID" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Monitoring Tindak Lanjut</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal" action="" method="POST" data-socket-name="monitoring-tindak-lanjut">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <label for="name">K/L Provinsi Tahun</label>
                            <select name="unit" id="unit" class="form-control w-100 unit_select2">
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="anggaran">Anggaran</label>
                            <input type="text" name="anggaran" id="anggaran" class="form-control currency">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="tahun_anggaran">Tahun Anggaran</label>
                            <input type="text" name="tahun_anggaran" id="tahun_anggaran" class="form-control">
                        </div>
                        <div class="col-md-12 col-12">
                            <label for="temuan">Temuan</label>
                            <textarea name="temuan" id="temuan" class="form-control"></textarea>
                        </div>
                        <div class="col-md-12 col-12">
                            <label for="rekom">Rekom</label>
                            <textarea name="rekom" id="rekom" class="form-control"></textarea>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="status_tl_s">Status TL S</label>
                            <input type="number" name="status_tl_s" id="status_tl_s" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="status_tl_bs">Status TL BS</label>
                            <input type="number" name="status_tl_bs" id="status_tl_bs" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="status_tl_bd">Status TL BD</label>
                            <input type="number" name="status_tl_bd" id="status_tl_bd" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="status_tl_tptd">Status TL TPTD</label>
                            <input type="number" name="status_tl_tptd" id="status_tl_tptd" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="jumlah">Jumlah</label>
                            <input type="text" name="jumlah" id="jumlah" class="form-control currency">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="setor">Setor</label>
                            <input type="text" name="setor" id="setor" class="form-control currency">
                        </div>
                        <div class="col-md-12 col-12">
                            <label for="catatan">Catatan</label>
                            <textarea name="catatan" id="catatan" class="form-control"></textarea>
                        </div>
                        <div class="col-md-12 col-12">
                            <label for="link_lha">Link LHA</label>
                            <input type="text" name="link_lha" id="link_lha" class="form-control">
                        </div>
                        {{-- <div class="col-md-6 col-12">
                            <label for="sisa">Sisa</label>
                            <input type="text" name="sisa" id="sisa" class="form-control currency">
                        </div> --}}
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
