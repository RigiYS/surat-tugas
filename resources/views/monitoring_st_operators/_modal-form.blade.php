@push('metas')
    <meta name="csrf_token" content="{{ csrf_token() }}">
@endpush

@push('scripts')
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

        const initAnggaranSelect2 = () => {
            $('.nomor_akun_id_select2').select2({
                placeholder: 'Nomor Akun',
                ajax: {
                    url: '{{ route('api.nomor-akun') }}',
                    dataType: 'json'
                    // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
                }
            })
            $('.tim_anggaran_id_select2').select2({
                placeholder: 'Tim Anggaran',
                ajax: {
                    url: '{{ route('api.tim-anggaran') }}',
                    dataType: 'json'
                    // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
                }
            })
            $('.cara_bayar_id_select2').select2({
                placeholder: 'Cara Bayar',
                ajax: {
                    url: '{{ route('api.cara-bayar') }}',
                    dataType: 'json'
                    // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
                }
            })
            $('.type_select2').select2({
                placeholder: 'Jenis ST',
            })
        }

        const setAnggaran = (anggaran_anggaran) => {
            $('#is_anggaran').prop('checked', !$.isEmptyObject(anggaran_anggaran));

            const timAnggaranId = anggaran_anggaran?.tim_anggaran?.id || "";
            const timAnggaranNama = anggaran_anggaran?.tim_anggaran?.name || "";
            const nomorAkunId = anggaran_anggaran?.nomor_akun?.id || "";
            const nomorAkunNomor = anggaran_anggaran?.nomor_akun?.nomor || "";
            const nomorAkunKeterangan = anggaran_anggaran?.nomor_akun?.keterangan || "";
            const caraBayarId = anggaran_anggaran?.cara_bayar?.id || "";
            const caraBayarNama = anggaran_anggaran?.cara_bayar?.name || "";
            const anggaran = anggaran_anggaran?.anggaran || "";
            const realisasi = anggaran_anggaran?.realisasi || "";
            const note = anggaran_anggaran?.note || "";

            $('#anggaran').autoNumeric('set', anggaran);
            $('#realisasi').autoNumeric('set', realisasi);
            $('#tim_anggaran_id').html(
                    `<option value="${timAnggaranId}" selected>${timAnggaranNama}</option>`)
                .trigger('change');
            $('#nomor_akun_id').html(
                `<option value="${nomorAkunId}" selected>${nomorAkunNomor} - ${nomorAkunKeterangan}</option>`
            ).trigger('change');
            $('#cara_bayar_id').html(
                    `<option value="${caraBayarId}" selected>${caraBayarNama}</option>`)
                .trigger('change');
            $('#note').val(note);
        }

        const setNonAnggaran = (anggaran_non_anggaran) => {
            $('#is_non_anggaran').prop('checked', !$.isEmptyObject(anggaran_non_anggaran));
            const timAnggaranId = anggaran_non_anggaran?.tim_anggaran?.id || "";
            const timAnggaranNama = anggaran_non_anggaran?.tim_anggaran?.name || "";

            var newOption = new Option(timAnggaranNama, timAnggaranId, true, true);
            $('#tim_non_anggaran_id').html(newOption).trigger('change');
        }

        const getAnggaranInfo = async (st_id) => {
            const url = "{{ route('monitoring-st-operators.show', 'ST_ID') }}".replace("ST_ID", st_id)
            await $.ajax({
                method: 'GET',
                url
            }).then(res => {
                const anggaran = res.data?.anggaran_anggaran
                const non_anggaran = res.data?.anggaran_non_anggaran
                setAnggaran(anggaran)
                setNonAnggaran(non_anggaran)
            })
        }

        const openModal = async (data) => {
            $('#form-modal').trigger("reset");
            $('.data-anggaran').addClass('d-none');
            $('.btn-submit').prop('disabled', true);
            const st_id = data['st_id'] || '',
                start_date = data['start_date'] || "{{ date('Y-m-d') }}",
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

            if (st_id != '') {
                await getAnggaranInfo(st_id)
            } else {
                setAnggaran({})
                setNonAnggaran({})
            }

            @cannot('form-monitoring')
                $('input', 'select', 'textarea', '.users_select2').prop('disabled', true)
                $('.users_select2').select2("enable", false)
            @endcannot

            $('#is_anggaran').trigger('change')
            $('#is_non_anggaran').trigger('change')
            $('.data-anggaran').removeClass('d-none');
            $('.btn-submit').prop('disabled', false);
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

        $(document).on('change', '#start_date, #end_date', function() {
            const date1 = $('#start_date').val();
            const date2 = $('#end_date').val();

            checkHolidayInThatDay(date1, date2);
        });

        $('#is_anggaran').on('change', function() {
            const value = $(this).is(':checked');

            if (value) {
                $('.type_anggaran').removeClass('d-none')
            } else {
                $('#note').val("")
                $('#nomor_akun_id').html("<option value='' selected></option>").change()
                $('#cara_bayar_id').html("<option value='' selected></option>").change()
                $('.type_anggaran').addClass('d-none')
                initCurrency()
                clearCurrency()
            }
        })

        $('#is_non_anggaran').on('change', function() {
            const value = $(this).is(':checked');

            if (value) {
                $('.type_non_anggaran').removeClass('d-none')
            } else {
                $('.type_non_anggaran').addClass('d-none')
            }
        })

        initAnggaranSelect2();
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" data-bs-backdrop="static" tabindex="-1" id="formModal" role="dialog" aria-labelledby="formModalID"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Monitoring ST Operator</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-modal" action="" method="POST" data-socket-name="monitoring_st_operators">
                    @csrf
                    @method('PUT')
                    <div class="alert bg-warning holiday-is_exist text-sm d-none text-dark">
                        <span class="fa fa-warning"></span> Pada tanggal <b class="holiday-is_exist_tanggal"></b>
                        Terdapat acara <b class="holiday-is_exist_info"></b>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label for="no_st">No ST</label>
                            <input type="text" name="no_st" id="no_st" class="form-control">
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
                            <label for="kegiatan">Kegiatan</label>
                            <textarea name="kegiatan" id="kegiatan" class="form-control" rows="5"></textarea>
                        </div>


                        <div class="col-12">
                            <label for="lokasi">Lokasi</label>
                            <textarea rows="3" name="lokasi" id="lokasi" class="form-control"></textarea>
                        </div>

                        <div class="col-6 mb-3">
                            <label for="file_undangan">File Undangan</label><br>
                            <div id="file_undangan_layout" class="d-flex">
                                @can('form-monitoring')
                                    <input type="file" name="file_undangan" id="file_undangan"
                                        accept="image/*,application/pdf">
                                @endcan
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <label for="file_st">File ST</label><br>
                            <div id="file_st_layout" class="d-flex">
                                @can('form-monitoring')
                                    <input type="file" name="file_st" id="file_st" accept="image/*,application/pdf">
                                @endcan
                            </div>
                        </div>
                    </div>
                    <div class="row data-anggaran">
                        <div class="col-md-6 col-12 d-flex align-items-center">
                            <input class="btn-check" type="checkbox" value="1" id="is_non_anggaran"
                                name="is_non_anggaran" autocomplete="off">
                            <label class="btn btn-outline-success mb-0" for="is_non_anggaran">
                                <span class="fa fa-check"></span> Non Anggaran
                            </label>
                        </div>
                        <div class="col-md-6 col-12 type_non_anggaran">
                            <label for="tim_non_anggaran_id">PIC Non Anggaran</label>
                            <select name="non_anggaran[tim_anggaran_id]" id="tim_non_anggaran_id"
                                class="form-control w-100 tim_anggaran_id_select2">
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3 data-anggaran">
                        <div class="col-md-6 col-12 d-flex align-items-center">
                            <input class="btn-check" type="checkbox" value="1" id="is_anggaran"
                                name="is_anggaran" autocomplete="off">
                            <label class="btn btn-outline-success mb-0" for="is_anggaran">
                                <span class="fa fa-check"></span> Anggaran
                            </label>
                        </div>
                        <div class="col-md-6 col-12 type_anggaran">
                            <label for="tim_anggaran_id">PIC Anggaran</label>
                            <select name="anggaran[tim_anggaran_id]" id="tim_anggaran_id"
                                class="form-control w-100 tim_anggaran_id_select2">
                            </select>
                        </div>
                        <div class="col-md-6 col-12 type_anggaran">
                            <label for="nomor_akun_id">No Akun</label>
                            <select name="anggaran[nomor_akun_id]" id="nomor_akun_id"
                                class="form-control w-100 nomor_akun_id_select2">
                            </select>
                        </div>
                        <div class="col-md-6 col-12 type_anggaran">
                            <label for="anggaran">Anggaran Kegiatan</label>
                            <input type="text" name="anggaran[anggaran]" id="anggaran"
                                class="form-control currency" data-a-sign="Rp ">
                        </div>
                        <div class="col-md-6 col-12 type_anggaran">
                            <label for="realisasi">Realisasi</label>
                            <input type="text" name="anggaran[realisasi]" id="realisasi"
                                class="form-control currency" data-a-sign="Rp ">
                        </div>
                        <div class="col-md-6 col-12 type_anggaran">
                            <label for="cara_bayar_id">Cara Bayar</label>
                            <select name="anggaran[cara_bayar_id]" id="cara_bayar_id"
                                class="form-control w-100 cara_bayar_id_select2">
                            </select>
                        </div>
                        <div class="col-md-12 type_anggaran">
                            <label for="note">Note Keuangan</label>
                            <textarea name="anggaran[note]" id="note" class="form-control"></textarea>
                        </div>
                    </div>
                </form>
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
                        <button type="submit" class="btn btn-primary btn-submit"
                            form="form-modal">{{ __('form.submit') }}</button>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
