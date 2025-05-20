<!--
=========================================================
* Soft UI Dashboard - v1.0.3
=========================================================

* Product Page: https://madtive.com/product/soft-ui-dashboard
* Copyright 2021 Creative Tim (https://madtive.com)
* Licensed under MIT (https://madtive.com/license)

* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    @stack('metas')
    <link rel="icon" type="favicon" href="../assets/img/favicon.ico">
    <title>
        Surat Tugas
    </title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Nucleo Icons -->
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css" integrity="sha512-q3eWabyZPc1XTCmF+8/LuE1ozpg5xxn7iO89yfSOd5/oKvyqLngoNGsx8jq92Y8eXJ/IRxQbEC+FGSYxtk2oiw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/select2-bootstrap-5-theme.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/select2-custom.css') }}" />

    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css?v=1.0.4') }}" rel="stylesheet" />
    <style>
        .dataTables_length .form-select {
            padding-right: 1.5rem !important;
        }

        .select2-container .select2-search--inline .select2-search__field {
            height: 25px;
            padding-left: 6px;
            padding-right: 6px;
        }
    </style>
    @stack('styles')
</head>

<body class="g-sidenav-show  bg-gray-100">
    @auth
        @yield('auth')

        <!-- Modal -->
        <div class="modal fade" data-bs-backdrop="static" id="formProfileModal" role="dialog"
            aria-labelledby="formProfileModalID" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="form-profile-modal" action="{{ route('profile.update') }}" method="POST"
                        data-socket-name="users">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 col-12">
                                    <label for="user-nip">NIP</label>
                                    <input type="text" name="nip" id="user-nip" class="form-control"
                                        value="{{ $userData->nip }}">
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="user-name">Nama</label>
                                    <input type="text" name="name" id="user-name" class="form-control"
                                        value="{{ $userData->name }}">
                                </div>

                                <div class="col-md-6 col-12">
                                    <label for="user-email">Email</label>
                                    <input type="text" name="email" id="user-email" class="form-control"
                                        value="{{ $userData->email }}">
                                </div>

                                <div class="col-md-6 col-12">
                                    <label for="user-unit_kerja_id">Kerja Unit</label>
                                    <select name="unit_kerja_id" id="user-unit_kerja_id"
                                        class="form-control w-100 kerja_unit_select2 select2">
                                        @if (!empty($userData->unit_kerja))
                                            <option value="{{ $userData->unit_kerja->id }}">
                                                {{ $userData->unit_kerja->name }}</option>
                                        @endif
                                    </select>
                                </div>


                                <div class="col-md-6 col-12">
                                    <label for="user-jabatan_id">Jabatan</label>
                                    <select name="jabatan_id" id="user-jabatan_id"
                                        class="form-control w-100 jabatan_select2 select2">
                                        @if (!empty($userData->jabatan))
                                            <option value="{{ $userData->jabatan->id }}">
                                                {{ $userData->jabatan->name }}</option>
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-6 col-12">
                                    <label for="user-jabatan_dalam_tim">Jabatan Dalam Tim</label>
                                    <select name="jabatan_dalam_tim" id="user-jabatan_dalam_tim"
                                        class="form-select w-100 jabatan_dalam_tim_select2 select2">
                                        <option value="">--- Pilih Satu ---</option>
                                        @foreach (\App\Models\User::JABATAN_DALAM_TIM as $value)
                                            <option
                                                value="{{ $value }}"{{ $userData->jabatan_dalam_tim === $value ? ' selected' : '' }}>
                                                {{ strtoupper($value) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 col-12">
                                    <label for="user-golongan">Golongan</label>
                                    <select name="golongan" id="user-golongan"
                                        class="form-select w-100 golongan_select2 select2">
                                        <option value="">--- Pilih Satu ---</option>
                                        @foreach (\App\Models\User::GOLONGAN as $value)
                                            <option
                                                value="{{ $value }}"{{ $userData->golongan === $value ? ' selected' : '' }}>
                                                GOLONGAN {{ strtoupper($value) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="user-phone">Telp</label>
                                    <input type="text" name="phone" id="user-phone" class="form-control"
                                        value="{{ $userData->phone }}">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="alert alert-info text-white">
                                        <span class="fa fa-exclamation-triangle"></span> Kosongkan Password jika tidak akan
                                        mengganti password!
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="user-password">Password</label>
                                    <input type="password" name="password" id="user-password" class="form-control">
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="user-password_confirmation">Password Konfirmasi</label>
                                    <input type="password" name="password_confirmation" id="user-password_confirmation"
                                        class="form-control">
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
    @endauth
    @guest
        @yield('guest')
    @endguest
    <!--   Core JS Files   -->
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/autoNumeric-min.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/socketio/socketio.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    @stack('dashboard')
    <script>
        const initCurrency = () => {
            $('.currency').autoNumeric("init", {
                aSep: '.',
                aDec: ',',
                aSign: 'Rp '
            });
        }
        const destroyCurrency = () => {
            $('input.currency').each(function(i) {
                var self = $(this);
                try {
                    var v = self.autoNumeric('get');
                    self.autoNumeric('destroy');
                    self.val(v);
                } catch (err) {
                    console.log("Not an autonumeric field: " + self.attr("name"));
                }
            });
        }
        const clearCurrency = () => {
            $('.currency').autoNumeric('set', "");
        }
        initCurrency()

        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
        @if (session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('error') }}",
                icon: 'success',
                confirmButtonColor: '#3085d6',
            })
        @endif
        @if (session('error'))
            Swal.fire({
                title: 'Error!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonColor: '#3085d6',
            })
        @endif

        socket = io("{{ config('app.socket_url') }}");

        const onSubmit = (url, socketname, data) => {
            $.ajax({
                type: 'POST',
                url,
                processData: false,
                contentType: false,
                data,
                success: function(response) {
                    Swal.fire({
                        title: response.error ? 'Error!' : 'Success!',
                        text: response.error || response.success || response.message,
                        icon: response.error ? 'error' : 'success',
                        confirmButtonColor: '#3085d6',
                    }).then(() => {
                        $('#formModal').modal('hide')
                        $('.btn-submit').removeAttr('disabled')

                        socket.emit('new_data', `${socketname}.refresh`)
                    })

                    initCurrency()
                },
                error: function(error) {
                    Swal.fire({
                        title: 'Error!',
                        text: error.responseJSON?.message || "Internal Server Error",
                        icon: 'error',
                        confirmButtonColor: '#3085d6',
                    })

                    $('.btn-submit').removeAttr('disabled');

                    initCurrency()
                }
            });
        }

        $(document).on('submit', '#form-modal', function(e) {
            e.preventDefault();
            destroyCurrency()
            const form = $('#form-modal')[0];
            const formData = new FormData(form);
            const action = $(this).attr('action')

            const socketname = $(this).data('socket-name')

            $('.btn-submit').attr('disabled', 'disabled');
            onSubmit(action, socketname, formData)
        })

        $(document).on('submit', '#form-profile-modal', function(e) {
            e.preventDefault();
            const form = $('#form-profile-modal')[0];
            const formData = new FormData(form);
            const action = $(this).attr('action')

            const socketname = $(this).data('socket-name')

            $('.btn-submit').attr('disabled', 'disabled');
            onSubmit(action, socketname, formData)
        })
        $(document).on('ready', function() {
            var csrfToken = $('[name="csrf_token"]');

            function refreshToken() {
                $.get('refresh-csrf').done(function(data) {
                    csrfToken.attr('content', data); // the new token
                    $('[name=_token]').val(data)
                });
            }

            setInterval(refreshToken, 3600000); // 1 hour
        })

        $('.btn-profile').on('click', function() {
            const formModal = new bootstrap.Modal('#formProfileModal', {
                keyboard: true,
                show: true
            }).show()
        })

        $('#formProfileModal .kerja_unit_select2').select2({
            placeholder: 'Pilih Kerja Unit',
            dropdownParent: $('#formProfileModal'),
            ajax: {
                url: '{{ route('api.kerja-unit') }}',
                dataType: 'json'
                // Additional AJAX parameters go here see the end of this chapter for the full code of this example
            }
        })

        $('#formProfileModal .jabatan_select2').select2({
            placeholder: 'Pilih Jabatan',
            dropdownParent: $('#formProfileModal'),
            ajax: {
                url: '{{ route('api.jabatan') }}',
                dataType: 'json'
                // Additional AJAX parameters go here see the end of this chapter for the full code of this example
            }
        })

        $('#formProfileModal .jabatan_dalam_tim_select2').select2({
            placeholder: 'Pilih Jabatan Dalam Tim',
            dropdownParent: $('#formProfileModal')
        })

        $('#formProfileModal .golongan_select2').select2({
            placeholder: 'Pilih Golongan',
            dropdownParent: $('#formProfileModal')
        })
    </script>
    @stack('scripts')
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="../assets/js/soft-ui-dashboard.min.js?v=1.0.3"></script>
</body>

</html>
