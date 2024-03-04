@push('styles')
    <style>
        .select2-container--default .select2-selection--single .select2-selection__clear {
            height: 40.8px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $('#filter-users').select2({
            placeholder: 'Pilih User',
            dropdownParent: $('#filterModal'),
            allowClear: true,
            ajax: {
                url: '{{ route('api.users') }}',
                dataType: 'json'
            }
        })

        $('#form-filter-modal').submit(function(e) {
            e.preventDefault()

            const user_id = $('#filter-users').val()
            onFilter(user_id)
        })
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" data-bs-backdrop="static" id="filterModal" role="dialog" aria-labelledby="filterModalID"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Filter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-filter-modal">
                <div class="modal-body">
                    <label for="#filter-users">User</label>
                    <div class="w-100">
                        <select id="filter-users" class="form-select form-sm mb-0 select2" name="filter-users"></select>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" data-bs-dismiss="modal" class="btn btn-secondary"
                        data-dismiss="modal">Batal</button>
                    <button type="submit" data-bs-dismiss="modal" class="btn btn-primary"
                        data-dismiss="modal">Filter</button>
                </div>
            </form>
        </div>
    </div>
</div>
