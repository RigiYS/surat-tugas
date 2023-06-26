@push('metas')
    <meta name="csrf_token" content="{{ csrf_token() }}">
@endpush

@push('styles')
    <link rel="stylesheet" href="../assets/plugins/select2/select2.min.css" />
    <link rel="stylesheet" href="../assets/plugins/select2/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="../assets/plugins/select2/select2-custom.css" />
    <style>
        .select2-container .select2-search--inline .select2-search__field {
            height: 25px;
            padding-left: 6px;
            padding-right: 6px;
        }
    </style>
@endpush

@push('scripts')
    <script src="../assets/plugins/select2/select2.min.js"></script>
    <script>
        const checkHolidayInThatDay = (date1, date2) => {
            $.ajax({
                url: `{{ route('hari-libur.check') }}?date1=${date1}&date2=${date2}`,
                success: function(res) {
                    if (res.data) {
                        $('.holiday-is_exist').removeClass('d-none')
                        $('.holiday-is_exist_tanggal').html(res.data.tanggal)
                        $('.holiday-is_exist_info').html(res.data.keterangan)

                        return
                    }

                    $('.holiday-is_exist').addClass('d-none')
                }
            })
        }

        const openModal = (data) => {
            const start_date = data['start_date'] || "{{ date('Y-m-d') }}",
                end_date = data['end_date'] || "{{ date('Y-m-d') }}",
                no_st = data['no_st'] || "",
                kegiatan = data['kegiatan'] || "",
                lokasi = data['lokasi'] || "",
                file_undangan = data['file_undangan'] || "",
                file_st = data['file_st'] || "",
                userIds = data['user-ids']?.toString()?.split(',') || [],
                userNames = data['user-names']?.split(',') || [],
                action = data['action'] || "",
                delete_action = data['delete_action'] || "",
                userOptions = userIds.reduce((a, v, i) => {
                    return a + `<option value="${v}">${userNames[i]}</option>`
                }, ""),
                file_undangan_link = `{{ asset('storage/file_undangan') }}`,
                file_st_link = `{{ asset('storage/file_st') }}`

            $('#no_st').val(no_st)
            $('#start_date').val(start_date)
            $('#end_date').val(end_date)
            $('#kegiatan').val(kegiatan)
            $('#lokasi').val(lokasi)
            $('#user_ids').html(userOptions)
            $('#user_ids').val(userIds).change()
            $('#form-modal').attr('action', action)
            $('.attachment_file_undangan').remove()
            $('.attachment_file_st').remove()

            checkHolidayInThatDay(start_date, end_date)

            if (file_undangan) {
                $('#file_undangan_layout').append(`<a href="${file_undangan_link}/${file_undangan}" target="_blank" class="attachment_file_undangan btn btn-sm btn-primary">
                    <span class="fa fa-download"></span>
                </a>`)
            }
            if (file_st) {
                $('#file_st_layout').append(`<a href="${file_st_link}/${file_st}" target="_blank" class="attachment_file_st btn btn-sm btn-primary">
                    <span class="fa fa-download"></span>
                </a>`)
            }

            if (!delete_action) {
                $('#delete-action').hide()
            } else {
                $('#delete-action').attr('data-action', delete_action)
                $('#delete-action').attr('data-name', kegiatan)
                $('#delete-action').show()
            }

            if (no_st != '') {
                $('#form-modal input[name="_method"]').val('PUT')
            } else {
                $('#form-modal input[name="_method"]').val('POST')
            }

            const formModal = new bootstrap.Modal('#formModal', {
                keyboard: true,
                show: true
            })

            if (action || delete_action) {
                formModal.show()
            }

            @cannot('form-monitoring')
                $('input', 'select', 'textarea', '.users_select2').prop('disabled', true)
                $('.users_select2').select2("enable", false)
            @endcannot
        }

        $('.users_select2').select2({
            placeholder: 'Pilih Pengguna',
            closeOnSelect: false,
            ajax: {
                url: '{{ route('api.users') }}',
                dataType: 'json'
                // Additional AJAX parameters go here see the end of this chapter for the full code of this example
            }
        })

        // $(document).on('select2:open', '.select2', function() {
        //     $('.select2-search__field').focus();
        // });

        $(document).on('change', '#start_date, #end_date', function() {
            const date1 = $('#start_date').val();
            const date2 = $('#end_date').val();

            checkHolidayInThatDay(date1, date2);
        });
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" data-bs-backdrop="static" id="formModal" role="dialog" aria-labelledby="formModalID"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Monitoring ST Operators</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal" action="" method="POST" data-socket-name="monitoring_st_operators">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    @csrf
                    <div class="alert bg-warning holiday-is_exist text-sm d-none text-dark">
                        <span class="fa fa-warning"></span> Padat tanggal <b class="holiday-is_exist_tanggal"></b>
                        Terdapat acara <b class="holiday-is_exist_info"></b>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <label for="no_st">No ST</label>
                            <input type="text" name="no_st" id="no_st" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="kegiatan">Kegiatan</label>
                            <input type="text" name="kegiatan" id="kegiatan" class="form-control">
                        </div>

                        <div class="col-md-6 col-12">
                            <label for="start_date">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="end_date">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control">
                        </div>

                        <div class="col-12">
                            <label for="user_ids">Users</label>
                            <select name="user_ids[]" id="user_ids" class="form-select w-100 users_select2"
                                multiple="multiple">
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="lokasi">Lokasi</label>
                            <textarea rows="3" name="lokasi" id="lokasi" class="form-control"></textarea>
                        </div>

                        <div class="col-6">
                            <label for="file_undangan">File Undangan</label><br>
                            <div id="file_undangan_layout" class="d-flex">
                                @can('form-monitoring')
                                    <input type="file" name="file_undangan" id="file_undangan"
                                        accept="image/*,application/pdf">
                                @endcan
                            </div>
                        </div>
                        <div class="col-6">
                            <label for="file_st">File ST</label><br>
                            <div id="file_st_layout" class="d-flex">
                                @can('form-monitoring')
                                    <input type="file" name="file_st" id="file_st" accept="image/*,application/pdf">
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <div>
                        @can('form-monitoring')
                            <button type="button" id="delete-action" data-socket-name="monitoring_st_operators"
                                class="btn btn-danger delete-action-button"
                                socket-name="monitoring_st_operators">Delete</button>
                        @endcan
                    </div>
                    <div>
                        <button type="button" data-bs-dismiss="modal" class="btn btn-secondary"
                            data-dismiss="modal">Batal</button>
                        @can('form-monitoring')
                            <button type="submit" class="btn btn-primary btn-submit">{{ __('form.submit') }}</button>
                        @endcan
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
