<form action="" id="form-delete" method="POST" data-socket-name="">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
    <script>
        $(document).on('click', '.delete-action-button', function() {
            const form = $('#form-delete');
            const action = $(this).data('action') || '#';
            const type = $(this).data('type') || 'data';
            const name = $(this).data('name') || 'ini';
            const socketname = $(this).data('socket-name')
            const customTitle = $(this).data('alert-title');
            const customText = $(this).data('alert-text');
            const confirmButtonText = $(this).data('confirm-button-text');
            const cancelButtonText = $(this).data('cancel-button-text');
            $('#form-delete').attr('data-socket-name', socketname)
            $(form).attr('action', action);
            Swal.fire({
                    icon: 'warning',
                    showCancelButton: true,
                    title: customTitle ? customTitle : `Hapus ${type}?`,
                    text: customText ? customText : `Anda yakin ingin menghapus ${type} ${name}?`,
                    confirmButtonText: confirmButtonText ? confirmButtonText : 'Ya, Hapus saja',
                    cancelButtonText: cancelButtonText ? cancelButtonText : `Tidak`,
                })
                .then((result) => {
                    if (result.value) $(form).submit();
                });
        });
        $(document).on('submit', '#form-delete', function(e) {
            e.preventDefault();

            var formData = $(this).serialize();
            const socketname = $(this).data('socket-name')
            console.log(socketname)

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: formData,
                success: function(response) {
                    Swal.fire({
                        title: response.error ? 'Error!' : 'Success!',
                        text: response.error || response.success,
                        icon: response.error ? 'error' : 'success',
                        confirmButtonColor: '#3085d6',
                    }).then(() => {
                        $('#formModal').modal('hide')
                        $('.btn-submit').removeAttr('disabled');
                        socket.emit('new_data', `${socketname}.refresh`)
                    })
                },
                error: function(error) {
                    Swal.fire({
                        title: 'Error!',
                        text: "Internal Server Error",
                        icon: 'error',
                        confirmButtonColor: '#3085d6',
                    })
                }
            });

        })
    </script>
@endpush
