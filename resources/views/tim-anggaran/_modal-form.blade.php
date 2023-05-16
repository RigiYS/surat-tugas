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
            const name = $(this).data('name') || "";
            const anggaran = $(this).data('anggaran') || "";
            const indukUnitId = $(this).data('induk-unit-id') || "";
            const indukUnitName = $(this).data('induk-unit-name') || "";
            const action = $(this).data('action') || "";

            $('#name').val(name);
            $('#anggaran').val(anggaran);
            $('#induk_unit_kerja_id').html(`<option value="${indukUnitId}" selected>${indukUnitName}</option>`);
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

        $('.induk_kerja_unit_select2').select2({
            placeholder: 'Pilih Induk Kerja Unit',
            dropdownParent: $('.modal'),
            ajax: {
                url: '{{ route('api.induk-kerja-unit') }}',
                dataType: 'json'
                // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
            }

        })
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" id="formModal" role="dialog" aria-labelledby="formModalID" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tim Anggaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <label for="induk_unit_kerja_id">Induk Unit Kerja</label>
                    <select name="induk_unit_kerja_id" id="induk_unit_kerja_id"
                        class="form-control w-100 induk_kerja_unit_select2">
                    </select>
                </div>
                <div class="modal-body">
                    <label for="name">Nama</label>
                    <input type="text" name="name" id="name" class="form-control">
                </div>
                <div class="modal-body">
                    <label for="anggaran">Anggaran</label>
                    <input type="number" name="anggaran" id="anggaran" class="form-control">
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
