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
    <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- CSS Files -->
    <link id="pagestyle" href="../assets/css/soft-ui-dashboard.css?v=1.0.4" rel="stylesheet" />
    <style>
        .dataTables_length .form-select {
            padding-right: 1.5rem !important;
        }
    </style>
    @stack('styles')
</head>

<body class="g-sidenav-show  bg-gray-100">
    @auth
        @yield('auth')
    @endauth
    @guest
        @yield('guest')
    @endguest
    <!--   Core JS Files   -->
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/sweetalert.min.js"></script>
    <script src="../assets/js/plugins/jquery.min.js"></script>
    <script src="{{ asset('assets/js/plugins/autoNumeric-min.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script src="{{ asset('assets/plugins/socketio/socketio.min.js') }}"></script>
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
            var form = $(this);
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

        $(document).on('submit', '#form-modal', function(e) {
            e.preventDefault();
            destroyCurrency()
            const form = $('#form-modal')[0];
            const formData = new FormData(form);

            const socketname = $(this).data('socket-name')

            $('.btn-submit').attr('disabled', 'disabled');
            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                processData: false,
                contentType: false,
                data: formData,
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
        })
        $(document).on('ready', function() {
            initCurrency()
            var csrfToken = $('[name="csrf_token"]');

            function refreshToken() {
                $.get('refresh-csrf').done(function(data) {
                    csrfToken.attr('content', data); // the new token
                    $('[name=_token]').val(data)
                });
            }

            setInterval(refreshToken, 3600000); // 1 hour
        })
    </script>
    @stack('scripts')
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="../assets/js/soft-ui-dashboard.min.js?v=1.0.3"></script>
</body>

</html>
