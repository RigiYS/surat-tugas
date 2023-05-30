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
            const month = $(this).data('month') || "{{ (int) date('m') }}";
            const year = $(this).data('year') || "{{ (int) date('Y') }}";
            const anggaran = $(this).data('anggaran') || "";
            const timAnggaranId = $(this).data('tim_anggaran_id') || "";
            const timAnggaranNama = $(this).data('tim_anggaran_nama') || "";
            const action = $(this).data('action') || "";

            $('#anggaran').val(anggaran);
            $('#month').val(month);
            $('#year').val(year);
            $('#tim_anggaran_id').html(`<option value="${timAnggaranId}" selected>${timAnggaranNama}</option>`);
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

        $('.tim_anggaran_id_select2').select2({
            placeholder: 'No ST',
            dropdownParent: $('.modal'),
            ajax: {
                url: '{{ route('api.tim-anggaran') }}',
                dataType: 'json'
                // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
            }
        })
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="formModalID" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tim Anggaran Bulan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal" action="" method="POST" data-socket-name="tim-anggaran-bulans">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <label for="month">Bulan</label>
                            <select name="month" id="month" class="form-select">
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}">
                                        {{ date('F', strtotime("2001-{$i}-01")) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="year">Tahun</label>
                            <select name="year" id="year" class="form-select">
                                @for ($i = date('Y') - 5; $i <= date('Y'); $i++)
                                    <option value="{{ $i }}">
                                        {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="anggaran">Anggaran</label>
                            <input type="text" name="anggaran" id="anggaran" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="tim_anggaran_id">Tim Anggaran</label>
                            <select name="tim_anggaran_id" id="tim_anggaran_id"
                                class="form-control w-100 tim_anggaran_id_select2">
                            </select>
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
