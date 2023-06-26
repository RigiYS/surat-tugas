@push('metas')
    <meta name="csrf_token" content="{{ csrf_token() }}">
@endpush

@push('scripts')
    <script>
        $(document).on('click', '.btn-form-modal', function(event) {
            const anggaran = $(this).data('anggaran') || "";
            const tahun = $(this).data('tahun') || "";
            const action = $(this).data('action') || "";

            $('#anggaran').val(anggaran);
            $('#tahun').val(tahun);
            $('#form-modal').attr('action', action);

            if (anggaran != '') {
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
<div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="formModalID" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Anggaran Keseluruhan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal" action="" method="POST" data-socket-name="anggaran-keseluruhan">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="anggaran">Anggaran</label>
                        <input type="text" name="anggaran" id="anggaran" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="tahun">Tahun</label>
                        <select name="tahun" id="tahun" class="form-select">
                            @for ($i = date('Y') - 5; $i <= date('Y'); $i++)
                                <option value="{{ $i }}">
                                    {{ $i }}</option>
                            @endfor
                        </select>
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
