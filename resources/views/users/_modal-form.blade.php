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
            const nip = $(this).data('nip') || ""
            const name = $(this).data('name') || ""
            const email = $(this).data('email') || ""
            const roles = $(this).data('roles') || ""
            const unitKerjaId = $(this).data('unit-kerja-id') || ""
            const unitKerjaName = $(this).data('unit-kerja-name') || ""
            const jabatanId = $(this).data('jabatan-id') || ""
            const jabatanName = $(this).data('jabatan-name') || ""
            const jabatan_dalam_tim = $(this).data('jabatan_dalam_tim') || ""
            const golongan = $(this).data('golongan') || ""
            const status_pegawai = $(this).data('status_pegawai') || ""
            const phone = $(this).data('phone') || ""
            const photo = $(this).data('photo') || ""
            const action = $(this).data('action') || ""

            $('#nip').val(nip)
            $('#name').val(name)
            $('#email').val(email)
            $('#password').val("")
            $('#password_confirmation').val("")
            $('#unit_kerja_id').html(`<option value="${unitKerjaId}" selected>${unitKerjaName}</option>`)
            $('#jabatan_id').html(`<option value="${jabatanId}" selected>${jabatanName}</option>`)
            $('#jabatan_dalam_tim').val(jabatan_dalam_tim).change()
            $('#golongan').val(golongan).change()
            $('#status_pegawai').val(status_pegawai).change()
            $('#phone').val(phone)
            $('#form-modal').attr('action', action)
            $('#roles').val(roles.split(', ')).change()

            if (name != '') {
                $('#form-modal input[name="_method"]').val('PUT')
            } else {
                $('#form-modal input[name="_method"]').val('POST')
            }

            const formModal = new bootstrap.Modal('#formModal', {
                keyboard: true,
                show: true
            }).show()
        })

        $('.kerja_unit_select2').select2({
            placeholder: 'Pilih Kerja Unit',
            dropdownParent: $('.modal'),
            ajax: {
                url: '{{ route('api.kerja-unit') }}',
                dataType: 'json'
                // Additional AJAX parameters go here see the end of this chapter for the full code of this example
            }
        })

        $('.jabatan_select2').select2({
            placeholder: 'Pilih Jabatan',
            dropdownParent: $('.modal'),
            ajax: {
                url: '{{ route('api.jabatan') }}',
                dataType: 'json'
                // Additional AJAX parameters go here see the end of this chapter for the full code of this example
            }
        })

        $('.jabatan_dalam_tim_select2').select2({
            placeholder: 'Pilih Jabatan Dalam Tim',
            dropdownParent: $('.modal')
        })

        $('.golongan_select2').select2({
            placeholder: 'Pilih Golongan',
            dropdownParent: $('.modal')
        })

        $('.status_pegawai_select2').select2({
            placeholder: 'Pilih Status Pegawai',
            dropdownParent: $('.modal')
        })

        $('.roles_select2').select2({
            placeholder: 'Pilih Role',
            dropdownParent: $('.modal')
        })

        $(document).on('select2:open', '.select2', function() {
            $('.select2-search__field').focus();
        });
    </script>
@endpush

<!-- Modal -->
<div class="modal fade" data-bs-backdrop="static" id="formModal" role="dialog" aria-labelledby="formModalID"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal" action="" method="POST" data-socket-name="users">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <label for="nip">NIP</label>
                            <input type="text" name="nip" id="nip" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="name">Nama</label>
                            <input type="text" name="name" id="name" class="form-control">
                        </div>

                        <div class="col-md-6 col-12">
                            <label for="email">Email</label>
                            <input type="text" name="email" id="email" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="unit_kerja_id">Kerja Unit</label>
                            <select name="unit_kerja_id" id="unit_kerja_id"
                                class="form-control w-100 kerja_unit_select2 select2">
                            </select>
                        </div>


                        <div class="col-md-6 col-12">
                            <label for="jabatan">Jabatan</label>
                            <select name="jabatan_id" id="jabatan_id"
                                class="form-control w-100 jabatan_select2 select2">
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="name">Jabatan Dalam Tim</label>
                            <select name="jabatan_dalam_tim" id="jabatan_dalam_tim"
                                class="form-select w-100 jabatan_dalam_tim_select2 select2">
                                <option value="">--- Pilih Satu ---</option>
                                @foreach (\App\Models\User::JABATAN_DALAM_TIM as $value)
                                    <option value="{{ $value }}">{{ strtoupper($value) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-12">
                            <label for="golongan">Golongan</label>
                            <select name="golongan" id="golongan" class="form-select w-100 golongan_select2 select2">
                                <option value="">--- Pilih Satu ---</option>
                                @foreach (\App\Models\User::GOLONGAN as $value)
                                    <option value="{{ $value }}">GOLONGAN {{ strtoupper($value) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="unit_kerja">Status Pegawai</label>
                            <select name="status_pegawai" id="status_pegawai"
                                class="form-select w-100 status_pegawai_select2 select2">
                                <option value="">--- Pilih Satu ---</option>
                                @foreach (\App\Models\User::STATUS_PEGAWAI as $value)
                                    <option value="{{ $value }}">{{ strtoupper($value) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <label for="role">Roles</label>
                            <select name="roles[]" id="roles" class="form-select w-100 roles_select2 select2"
                                multiple="multiple">
                                @foreach (\App\Models\Role::TYPE as $value)
                                    <option value="{{ $value }}">{{ strtoupper($value) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="phone">Telp</label>
                            <input type="text" name="phone" id="phone" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control">
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="password_confirmation">Password Konfirmasi</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label for="photo">Foto</label><br>
                            <input type="file" name="photo" accept="image/*" id="photo">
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
