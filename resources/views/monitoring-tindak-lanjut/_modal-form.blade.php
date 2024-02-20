@push('metas')
    <meta name="csrf_token" content="{{ csrf_token() }}">
@endpush

@push('scripts')
    <script>
        $(document).on('click', '.btn-form-modal', function(event) {
            const name = $(this).data('name') || "";
            const temuan = $(this).data('temuan') || "";
            const rekom = $(this).data('rekom') || "";
            const status_tl_s = $(this).data('status_tl_s') || "";
            const status_tl_bs = $(this).data('status_tl_bs') || "";
            const status_tl_bd = $(this).data('status_tl_bd') || "";
            const status_tl_tptd = $(this).data('status_tl_tptd') || "";
            const jumlah = $(this).data('jumlah') || "";
            const setor = $(this).data('setor') || "";
            const action = $(this).data('action') || "";

            $('#name').val(name);
            $('#temuan').val(temuan);
            $('#rekom').val(rekom);
            $('#status_tl_s').val(status_tl_s);
            $('#status_tl_bs').val(status_tl_bs);
            $('#status_tl_bd').val(status_tl_bd);
            $('#status_tl_tptd').val(status_tl_tptd);
            $('#jumlah').autoNumeric('set', jumlah);
            $('#setor').autoNumeric('set', setor);
            $('#form-modal').attr('action', action);

            if (name != '') {
                $('#form-modal input[name="_method"]').val('PUT')
            } else {
                $('#form-modal input[name="_method"]').val('POST')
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
    <div class="modal-dialog" role="document">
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
                            <input type="text" name="name" id="name" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="temuan">Temuan</label>
                            <input type="number" name="temuan" id="temuan" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="rekom">Rekom</label>
                            <input type="number" name="rekom" id="rekom" class="form-control">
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
