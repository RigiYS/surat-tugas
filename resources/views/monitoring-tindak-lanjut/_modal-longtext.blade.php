@push('metas')
    <meta name="csrf_token" content="{{ csrf_token() }}">
@endpush

@push('scripts')
    <script>
        $(document).on('click', '.btn-explain', function(event) {
            const title = $(this).data('title') || "";
            const text = $(this).data('text') || "";

            $('.explain-title').html(title);
            $('.explain-text').html(text);

            const explainModal = new bootstrap.Modal('#explainModal', {
                keyboard: true,
                show: true
            }).show()
        });
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" id="explainModal" role="dialog" aria-labelledby="explainModalID" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title explain-title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="explain-text"></p>
            </div>
            <div class="modal-footer">
                <button type="button" data-bs-dismiss="modal" class="btn btn-secondary"
                    data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
