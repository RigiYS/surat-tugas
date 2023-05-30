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
            const kategoriPengawasanId = $(this).data('kategori-pengawasan-id') || "";
            const kategoriPengawasanName = $(this).data('kategori-pengawasan-name') || "";
            const action = $(this).data('action') || "";

            $('#name').val(name);
            $('#kategori_pengawasan_id').html(
                `<option value="${kategoriPengawasanId}" selected>${kategoriPengawasanName}</option>`);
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

        $('.kategori_pengawasan_select2').select2({
            placeholder: 'Pilih Kategori Pengawasan',
            dropdownParent: $('.modal'),
            ajax: {
                url: '{{ route('api.kategori-pengawasan') }}',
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
                <h5 class="modal-title">Sub Kategori Pengawasan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal" action="" method="POST" data-socket-name="sub-kategori-pengawasan">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <label for="kategori_pengawasan_id">Kategori Pengawasan</label>
                    <select name="kategori_pengawasan_id" id="kategori_pengawasan_id"
                        class="form-control w-100 kategori_pengawasan_select2">
                    </select>
                </div>
                <div class="modal-body">
                    <label for="name">Nama</label>
                    <input type="text" name="name" id="name" class="form-control">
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
