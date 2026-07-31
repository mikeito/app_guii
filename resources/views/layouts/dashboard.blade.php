<?php
use Illuminate\Support\Facades\Session;

$user = Session::get('user');
// $uri = explode('?', $_SERVER["REQUEST_URI"]);
// if (count($uri) > 1) {

//     $params = explode('&', $uri[1]);
//     $level = explode('=', $params[0])[1];
//     $menu = explode('=', $params[1])[1];
// }

$lang= $user->lang;
// dd(Session::get('locale'));

$title = env('APP_NAME');

if (Session::get('locale') === 'fr') {
    App::setLocale('fr');
}




?>

<!DOCTYPE html>
<html lang="{{$lang}}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="POS - Bootstrap Admin Template">
    <meta name="keywords"
        content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
    <meta name="author" content="Dreamguys - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | @yield('title')</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{asset('img/logo-small.png')}}">

    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">

    <link rel="stylesheet" href="{{asset('plugins/summernote/summernote-bs4.min.css')}}">

    <link rel="stylesheet" href="{{asset('css/animate.css')}}">

    <link rel="stylesheet" href="{{asset('plugins/select2/css/select2.min.css')}}">

    <link rel="stylesheet" href="{{asset('css/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/alertify/alertify.min.css')}}">


    <link rel="stylesheet" href="{{asset('plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/fontawesome/css/all.min.css')}}">

    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>

<body>
    <input type="hidden" name="edit" id="edit" value="{{$user->edit}}">
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <div class="main-wrapper">

        <div class="header">

            <div class="header-left active">
                <a href="{{route('/home')}}" class="logo">
                    <img src="{{asset('img/logos/'.$lang.'/logo.png')}}" alt="img">

                </a>
                <a href="{{route('/home')}}" class="logo-small">
                    <img src="{{asset('img/logos/'.$lang.'/logo-small.png')}}" alt="img">
                </a>
                <a id="toggle_btn" href="javascript:void(0);">
                </a>
            </div>

            <a id="mobile_btn" class="mobile_btn" href="#sidebar">
                <span class="bar-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </a>

            <ul class="nav user-menu">

                <li class="nav-item">
                    <div class="top-nav-search">
                        <a href="javascript:void(0);" class="responsive-search">
                            <i class="fa fa-search"></i>
                        </a>
                        {{-- <form action="#">
                            <div class="searchinputs">
                                <input type="text" placeholder="Search Here ...">
                                <div class="search-addon">
                                    <span><img src="assets/img/icons/closes.svg" alt="img"></span>
                                </div>
                            </div>
                            <a class="btn" id="searchdiv"><img src="assets/img/icons/search.svg" alt="img"></a>
                        </form> --}}
                    </div>
                </li>


                <li class="nav-item dropdown has-arrow flag-nav">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="javascript:void(0);"
                        role="button">
                        @if($lang=="fr")

                        <img src="{{asset('img/flags/fr.png')}}" alt="" height="20">
                        @else

                        <img src="{{asset('img/flags/us1.png')}}" alt="" height="20">
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="{{ url('lang/eng') }}" class="dropdown-item">
                            <img src="{{asset('img/flags/us.png')}}" alt="" height="16"> @lang('label.english')
                        </a>
                        <a href="{{ url('lang/fr') }}" class="dropdown-item">
                            <img src="{{asset('img/flags/fr.png')}}" alt="" height="16"> @lang('label.french')
                        </a>

                    </div>
                </li>


                <li class="nav-item dropdown">
                    <a href="javascript:void(0);" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                        <img src="{{asset('img/icons/notification-bing.svg')}}" alt="img"> <span
                            class="badge rounded-pill">0</span>
                    </a>
                    <div class="dropdown-menu notifications">
                        <div class="topnav-dropdown-header">
                            <span class="notification-title">@lang('label.notifications')</span>
                            <a href="javascript:void(0)" class="clear-noti"> @lang('label.clear_all') </a>
                        </div>
                        <div class="noti-content">
                            <ul class="notification-list">
                                <li class="notification-message">
                                    <a href="">
                                        <div class="media d-flex">
                                            <span class="avatar flex-shrink-0">
                                                <img alt="" src="{{asset('img/profiles/user_profile.png')}}">
                                            </span>
                                            {{-- <div class="media-body flex-grow-1">
                                                <p class="noti-details"><span class="noti-title">MINFI</span> nouveau avis sur convention <span class="noti-title">convention N°4435678</span>
                                                </p>
                                                <p class="noti-time"><span class="notification-time">il y'a 4 minutes</span>
                                                </p>
                                            </div> --}}
                                        </div>
                                    </a>
                                </li>

                            </ul>
                        </div>
                        <div class="topnav-dropdown-footer">
                            <a href=""> @lang('label.notifications')</a>
                        </div>
                    </div>
                </li>

                <li class="nav-item dropdown has-arrow main-drop">
                    <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
                        <span class="user-img"><img src="{{asset('img/profiles/user_profile.png')}}" alt="">
                            <span class="status online"></span></span>
                    </a>
                    <div class="dropdown-menu menu-drop-user">
                        <div class="profilename">
                            <div class="profileset">
                                <span class="user-img"><img src="{{asset('img/profiles/user_profile.png')}}" alt="">
                                    <span class="status online"></span></span>
                                <div class="profilesets">
                                    <h6>{{$user->username}}</h6>
                                    @if ($user->privilege==1)
                                    <h5>Inscrit</h5>

                                    @endif
                                    @if ($user->privilege==6)
                                    <h5>Investisseur</h5>

                                    @endif
                                    @if ($user->privilege==2)
                                        <h5>Récepteur</h5>

                                    @endif
                                    @if ($user->privilege==3)
                                        <h5>Gestionnaire</h5>

                                    @endif
                                    @if ($user->privilege==4)
                                        <h5>Evaluateur</h5>

                                    @endif
                                    @if ($user->privilege==5)
                                        <h5>MINFI</h5>

                                    @endif
                                </div>
                            </div>
                            <hr class="m-0">
                            <a class="dropdown-item" href=""> <i class="me-2" data-feather="user"></i> @lang('label.my_profile')</a>
                            @if($user->privilege=="3")
                            <a class="dropdown-item" href="{{route('/settings')}}"><i class="me-2"
                                    data-feather="settings"></i>@lang('label.settings')</a>
                            @endif
                            <hr class="m-0">
                            <a class="dropdown-item logout pb-0" href="{{route('/logout')}}"><img
                                    src="{{asset('img/icons/log-out.svg')}}" class="me-2" alt="img">@lang('label.logout')</a>
                        </div>
                    </div>
                </li>
            </ul>


            <div class="dropdown mobile-user-menu">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                    aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="">@lang('label.my_profile')e</a>
                    @if($user->privilege=="3")
                        <a class="dropdown-item" href="{{route('/settings')}}">@lang('label.settings')</a>
                    @endif
                    <a class="dropdown-item" href="{{route('/logout')}}">@lang('label.logout')</a>
                </div>
            </div>

        </div>

        @include('layouts.includes.aside')
        <div class="page-wrapper">
            @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h4>Succès!</h4>
                {{$message}}
                <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
            @elseif ($message = Session::get('danger'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h4>Error !</h4>
                {{$message}}
                <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
            @elseif ($message = Session::get('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <h4>Alert!</h4>
                {{$message}}
                <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
            @endif
                
            @yield('content')
        </div>



    </div>


    <script src="{{asset('js/jquery-3.6.0.min.js')}}"></script>

    <script src="{{asset('js/feather.min.js')}}"></script>

    <script src="{{asset('js/jquery.slimscroll.min.js')}}"></script>



    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>

    <script src="{{asset('plugins/select2/js/select2.min.js')}}"></script>

    {{-- <script src="{{asset('plugins/sweetalert/sweetalert2.all.min.js')}}"></script> --}}
    <script src="{{asset('plugins/alertify/alertify.min.js')}}"></script>
    <script src="{{asset('plugins/alertify/custom-alertify.min.js')}}"></script>
    {{-- <script src="{{asset('plugins/sweetalert/sweetalerts.min.js')}}"></script> --}}
    <script src="{{ asset('plugins/accounting/js/accounting.min.js') }}"></script>
    <script src="{{asset('plugins/summernote/summernote-bs4.min.js')}}"></script>



    <!-- Material Design -->
    <script src="{{ asset('js/material/material.min.js') }}"></script>
    <script src="{{ asset('js/ripples/ripples.min.js') }}"></script>

    <!-- DataTables -->
    <script src="{{ asset('plugins/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/js/dataTables.bootstrap.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/FixedHeader-3.1.6/js/dataTables.fixedHeader.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/Responsive-2.2.3/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/Responsive-2.2.3/js/responsive.bootstrap.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/Buttons-1.6.1/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/Buttons-1.6.1/js/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/Buttons-1.6.1/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/Buttons-1.6.1/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/pdfmake-0.1.36/pdfmake.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/pdfmake-0.1.36/vfs_fonts.js') }}"></script>
    <script src="{{ asset('plugins/datatables/JSZip-2.5.0/jszip.min.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <!-- sweetalerts2 -->
    <script src="{{ asset('plugins/sweet-alerts/js/sweetalert.min.js') }}"></script>

    <!-- iCheck for checkboxes and radio inputs -->
    {{-- <script src="{{asset('plugins/iCheck/icheck.min.js')}}"></script> --}}

    <!-- accounting -->
    <script src="{{ asset('plugins/accounting/js/accounting.min.js') }}"></script>

    <!-- date -->
    @if ($user->lang === 'fr')
        <script src="{{ asset('plugins/date/js/date-fr-FR.js') }}"></script>
    @else
        <script src="{{ asset('plugins/date/js/date-en-GB.js') }}"></script>
    @endif

    <!-- Written Number -->
    <script src="{{ asset('plugins/written-number/js/written-number.min.js') }}"></script>

    <!-- AdminLTE App -->
    <script src="{{ asset('js/adminlte/adminlte.min.js') }}"></script>

    <!-- SlimScroll -->
    <script src="{{ asset('plugins/jquery-slimscroll/jquery.slimscroll.min.js') }}"></script>

    <!-- Sisyphus -->
    <script src="{{ asset('plugins/sisyphus/sisyphus.min.js') }}"></script>

    <!-- printJS -->
    <script src="{{ asset('plugins/printJS/js/print.min.js') }}"></script>

    <!-- Easy Timer -->
    <script src="{{ asset('plugins/easytimer/easytimer.min.js') }}"></script>

    <!-- Idle Timer -->
    <script src="{{ asset('plugins/jquey-idletimer/idle-timer.min.js') }}"></script>

    <!-- Preloader -->
    <script src="{{ asset('plugins/preloader/js/preloader.min.js') }}"></script>

    <script src="{{asset('js/script.js')}}"></script>
    <script>
        $(document).ready(function () {

            if ($('#edit').val() !== 'null') {


                let changeURL = "{{url('user/change')}}";

                swal({
                    title: "@lang('label.editpass')",
                    icon: 'info',
                    closeOnClickOutside: false,
                    allowOutsideClick: false,
                    closeOnEsc: false,
                    content: {
                        element: 'input',
                        attributes: {
                            placeholder: "@lang('placeholder.newpass')",
                            type: 'password',
                            autocapitalize: 'off',
                        }
                    },
                    buttons: {
                        confirm: {
                            text: " @lang('label.edit')",
                            visible: true,
                            closeModal: false,
                            className: "btn bg-aqua fa fa-edit"
                        },
                    },
                }).then(function (result) {
                    if (result) {
                        post(changeURL, {user: '{{$user->iduser}}', password: result, _token: '{{csrf_token()}}'});
                    } else {
                        swal({
                            title: "@lang('label.editpass')",
                            icon: 'warning',
                            closeOnClickOutside: false,
                            allowOutsideClick: false,
                            closeOnEsc: false,
                            content: {
                                element: 'input',
                                attributes: {
                                    placeholder: "@lang('placeholder.newpass')",
                                    type: 'password',
                                    autocapitalize: 'off',
                                }
                            },
                            buttons: {
                                confirm: {
                                    text: " @lang('label.edit')",
                                    visible: true,
                                    closeModal: false,
                                    className: "btn bg-aqua fa fa-edit"
                                },
                            },
                        }).then(function (result) {
                            if (result) {
                                post(changeURL, {user: '{{$user->iduser}}', password: result, _token: '{{csrf_token()}}'});
                            } else {
                                swal({
                                    title: "@lang('label.editpass')",
                                    icon: 'error',
                                    closeOnClickOutside: false,
                                    allowOutsideClick: false,
                                    closeOnEsc: false,
                                    content: {
                                        element: 'input',
                                        attributes: {
                                            placeholder: "@lang('placeholder.newpass')",
                                            type: 'password',
                                            autocapitalize: 'off',
                                        }
                                    },
                                    buttons: {
                                        confirm: {
                                            text: " @lang('label.edit')",
                                            visible: true,
                                            closeModal: true,
                                            className: "btn bg-aqua fa fa-edit"
                                        },
                                    },
                                }).then(function (result) {
                                    if (result) {
                                        post(changeURL, {user: '{{$user->iduser}}', password: result, _token: '{{csrf_token()}}'});
                                    } else {
                                        location.href = '{{url('edit_logout')}}'
                                    }
                                });
                            }
                        });
                    }
                });
            }

            $('#sign_out').click(function () {
                mySwal("{{ $title }}", "@lang('confirm.logout_text')", "@lang('confirm.no')", "@lang('confirm.yes')", '#signOutForm');
            });

            $('#editPassBtn').click(function () {
                swal({
                    title: "@lang('label.old_pass')",
                    icon: 'info',
                    closeOnClickOutside: true,
                    allowOutsideClick: false,
                    closeOnEsc: true,
                    content: {
                        element: 'input',
                        attributes: {
                            placeholder: "@lang('placeholder.oldpass')",
                            type: 'password',
                            autocapitalize: 'off',
                        }
                    },
                    buttons: {
                        confirm: {
                            text: " @lang('label.next')",
                            visible: true,
                            closeModal: true,
                            className: "btn bg-aqua fa fa-arrow-right"
                        },
                    },
                }).then(function (result) {
                    if (result) {
                        swal({
                            title: "@lang('label.new_pass')",
                            icon: 'info',
                            closeOnClickOutside: true,
                            allowOutsideClick: false,
                            closeOnEsc: true,
                            content: {
                                element: 'input',
                                attributes: {
                                    placeholder: "@lang('placeholder.newpass')",
                                    type: 'password',
                                    autocapitalize: 'off',
                                }
                            },
                            buttons: {
                                confirm: {
                                    text: " @lang('label.edit')",
                                    visible: true,
                                    closeModal: true,
                                    className: "btn bg-aqua fa fa-edit"
                                },
                            },
                        }).then(function (result2) {
                            if (result2) {
                                post('{{url('user/update')}}', {user: '{{$user->iduser}}', oldpass: result, password: result2, _token: '{{csrf_token()}}'});
                            }
                        });
                    }
                });
            });

            $.ajax({
                url: "{{url('getPlatParam')}}",
                method: 'GET',
                success: function (response) {
                    localStorage.setItem('plat_param', JSON.stringify(response));
                    sessionStorage.setItem('plat_param', JSON.stringify(response));
                }
            });



            // Datatable initialisation
            $('#admin-data-table, .datanew, #admin-data-table2').DataTable({
                paging: true,
                info: true,
                ordering: true,
                FixedHeader: true,
                language: {
                    url: "{{ asset("plugins/datatables/lang/$user->lang.json") }}",
                },
                dom: 'lBfrtip',
                buttons: [
                        {
                            extend: 'copy',
                            text: '',
                            className: 'buttons-copy btn btn-sm bg-blue btn-raised fa fa-copy',
                            titleAttr: '@lang('label.copy')',
                            footer: true
                        },
                        {
                            extend: 'excel',
                            text: '',
                            className: 'buttons-excel btn btn-sm bg-blue btn-raised fa fa-file-excel-o',
                            titleAttr: '@lang('label.excel')',
                            footer: true
                        },
                        {
                            extend: 'pdf',
                            text: '',
                            className: 'buttons-pdf btn btn-sm bg-blue btn-raised fa fa-file-pdf-o',
                            titleAttr: '@lang('label.pdf')',
                            footer: true
                        },
                        {
                            extend: 'print',
                            text: '',
                            className: 'buttons-print btn btn-sm bg-blue btn-raised fa fa-print',
                            titleAttr: '@lang('label.print')',
                            footer: true
                        }
                    ],
                dom:
                    "<'row'<'col-sm-4'l><'col-sm-4'B><'col-sm-4'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            });

            $('#commis-data-table').DataTable({
                "lengthMenu": [[-1, 10, 25, 50, 100], ["All", 10, 25, 50, 100]],
                paging: true,
                info: true,
                responsive: true,
                ordering: true,
                FixedHeader: true,
                language: {
                    url: "{{ asset("plugins/datatables/lang/$user->lang.json") }}",
                },
                dom: 'lBfrtip',
                buttons: [
                        {
                            extend: 'copy',
                            text: '',
                            className: 'buttons-copy btn btn-sm bg-blue btn-raised fa fa-copy',
                            titleAttr: '@lang('label.copy')',
                            footer: true
                        },
                        {
                            extend: 'excel',
                            text: '',
                            className: 'buttons-excel btn btn-sm bg-blue btn-raised fa fa-file-excel-o',
                            titleAttr: '@lang('label.excel')',
                            footer: true
                        },
                        {
                            extend: 'pdf',
                            text: '',
                            className: 'buttons-pdf btn btn-sm bg-blue btn-raised fa fa-file-pdf-o',
                            titleAttr: '@lang('label.pdf')',
                            footer: true
                        },
                        {
                            extend: 'print',
                            text: '',
                            className: 'buttons-print btn btn-sm bg-blue btn-raised fa fa-print',
                            titleAttr: '@lang('label.print')',
                            footer: true
                        }
                    ],
                dom:
                    "<'row'<'col-sm-4'l><'col-sm-4'B><'col-sm-4'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            });

            $('#state-data-table, #state-data-table2, #state-data-table3, #state-data-table4').DataTable({
                paging: true,
                info: true,
                searching: true,
                responsive: true,
                ordering: true,
                FixedHeader: true,
                language: {
                    url: "{{ asset("plugins/datatables/lang/$user->lang.json") }}",
                },
            });

            $('#billet-data-table, #billet-data-table2, #billet-data-table3, #billet-data-table4').DataTable({
                paging: false,
                info: false,
                responsive: true,
                ordering: false,
                FixedHeader: true,
                language: {
                    url: "{{ asset("plugins/datatables/lang/$user->lang.json") }}",
                },
                searching: false
            });

            $('#other-data-table, #other-data-table2').DataTable({
                paging: true,
                pageLength: 10,
                info: true,
                responsive: true,
                ordering: false,
                FixedHeader: true,
                lengthChange: false,
                language: {
                    url: "{{ asset("plugins/datatables/lang/$user->lang.json") }}",
                },
                searching: false
            });

            $('#loan-data-table').DataTable({
                paging: false,
                info: false,
                responsive: true,
                searching: false,
                ordering: false,
                FixedHeader: true,
                language: {
                    url: "{{ asset("plugins/datatables/lang/$user->lang.json") }}",
                },
            });

            $('.fa-save').prop('title', "@lang('label.save')");
            $('.fa-edit').prop('title', "@lang('label.edit')");
            $('.fa-trash').prop('title', "@lang('label.delete')");
            $('.fa-trash-o').prop('title', "@lang('label.delete')");
            $('.fa-view').prop('title', "@lang('label.view')");
            $('.fa-recycle').prop('title', "@lang('label.reset')");
            $('.fa-refresh').prop('title', "@lang('label.reset')");
            $('.fa-check').prop('title', "@lang('label.free')");
            $('.fa-close').prop('title', "@lang('label.block')");
            $('.fa-print').prop('title', "@lang('label.print')");
            $('.fa-file-pdf-o').prop('title', "@lang('label.pdf')");
            $('.fa-file-excel-o').prop('title', "@lang('label.excel')");
            $('.fa-copy').prop('title', "@lang('label.copy')");
        });

        $('.backup').click(function () {
            swal({
                icon: 'warning',
                title: "@lang('sidebar.backup')",
                text: "@lang('confirm.backup_text')",
                closeOnClickOutside: false,
                allowOutsideClick: false,
                closeOnEsc: false,
                buttons: {
                    cancel: {
                        text: " @lang('confirm.no')",
                        value: false,
                        visible: true,
                        closeModal: true,
                        className: "btn bg-red fa fa-close"
                    },
                    confirm: {
                        text: " @lang('confirm.yes')",
                        value: true,
                        visible: true,
                        closeModal: true,
                        className: "btn bg-green fa fa-check"
                    },
                },
            }).then(function (isConfirm) {
                if (isConfirm) {
                    $('#backUp').submit();
                }
            });
        });

        (function ($) {
            let plat_param = JSON.parse(localStorage.getItem('plat_param'));

            let session = {
                inactiveTimeout: parseInt(parseInt(plat_param.inactive_duration) / 30),     //(ms) The time until we display a warning message
                warningTimeout: parseInt(plat_param.inactive_duration),                     //(ms) The time until we log them out
                minWarning: parseInt(plat_param.inactive_duration),                         //(ms) If they come back to page (on mobile), The minumum amount, before we just log them out
                warningStart: parseInt(parseInt(plat_param.inactive_duration) / 30),        //Timer running every second to countdown to logout
                warningTimer: parseInt(parseInt(plat_param.inactive_duration) / 30),        //Date time the warning was started
                warning: function () {                                                      //Logout function once warningTimeout has expired
                    swal({
                        title: "@lang('sidebar.user')",
                        icon: 'info',
                        closeOnClickOutside: false,
                        allowOutsideClick: false,
                        closeOnEsc: false,
                        content: {
                            element: 'input',
                            attributes: {
                                placeholder: "@lang('placeholder.password')",
                                type: 'password',
                                autocapitalize: 'off',
                            }
                        },
                        buttons: {
                            confirm: {
                                text: " @lang('label.verify')",
                                visible: true,
                                closeModal: false,
                                className: "btn bg-green fa fa-check"
                            },
                        },
                    }).then(function (result) {
                        if (result) {
                            $.ajax({
                                url: "{{url('check_session')}}",
                                method: "POST",
                                data: {
                                    user: '{{$user->iduser}}',
                                    password: result,
                                    _token: '{{csrf_token()}}'
                                },
                                success: function (response) {
                                    if (response.success) {
                                        swal({
                                            icon: 'success',
                                            title: "@lang('sidebar.user')",
                                            text: response.success,
                                            closeOnClickOutside: false,
                                            allowOutsideClick: false,
                                            closeOnEsc: false,
                                            buttons: {
                                                confirm: {
                                                    text: "OK",
                                                    value: true,
                                                    visible: true,
                                                    closeModal: true,
                                                    className: "btn bg-blue"
                                                },
                                            },
                                        });
                                        localStorage.removeItem('guii_verif_user');
                                        sessionStorage.removeItem('guii_verif_user');
                                    }

                                    if (response.danger) {
                                        location.href = '{{url('edit_logout')}}';
                                    }
                                }
                            });
                        } else {
                            location.href = '{{url('edit_logout')}}';
                        }
                    });
                },

                //  Keepalive Settings
                keepaliveTimer: null,
                keepaliveUrl: "",
                keepaliveInterval: parseInt(parseInt(plat_param.inactive_duration) * 2),   //(ms) the interval to call said url
                keepAlive: function () {
                    $.ajax({ url: session.keepaliveUrl });
                }
            };

            if (localStorage.hasOwnProperty('guii_verif_user') || sessionStorage.hasOwnProperty('guii_verif_user')) {
                session.warning();
            }

            $(document).on("idle.idleTimer", function (event, elem, obj) {
                //Get time when user was last active
                var diff = (+new Date()) - obj.lastActive - obj.timeout;
                var warning = (+new Date()) - diff;

                //On mobile js is paused, so see if this was triggered while we were sleeping
                if (diff >= session.warningTimeout) {
                    $("#mdlLoggedOut").modal("show");
                } else {
                    $("#myModal").modal("show");

                    session.warningStart = (+new Date()) - diff;

                    //Show dialog, and note the time
                    $('#sessionSecondsRemaining').html(Math.round((session.inactiveTimeout / 1000) - (((+new Date()) - session.warningStart) / 1000)));

                    //Update counter downer every second
                    var interval = setInterval(function () {
                        let remaining = Math.round((session.inactiveTimeout / 1000) - (((+new Date()) - session.warningStart) / 1000));

                        if (remaining > 0) {
                            $('#sessionSecondsRemaining').html(remaining);
                            if(remaining >= 10) {
                                $('#second').html("@lang('label.seconds')");
                            } else {
                                $('#second').html("@lang('label.second')");
                            }
                        } else if(remaining === 0) {
                            session.warning();
                            localStorage.setItem('guii_verif_user', 'blocked');
                            sessionStorage.setItem('guii_verif_user', 'blocked');
                            $("#myModal").modal("hide");
                            clearInterval(interval);
                        }
                    }, 1000)
                }
            });

            //  Create a timer to keep server session alive, independent of idle timer
            session.keepaliveTimer = setInterval(function () {
                session.keepAlive();
            }, session.keepaliveInterval);

            //  User clicked ok to extend session
            $("#extendSession").click(function () {
                clearTimeout(session.warningTimer);
            });

            //  User clicked logout
            $("#logoutSession").click(function () {
                session.warning();
                localStorage.setItem('guii_verif_user', 'blocked');
                sessionStorage.setItem('guii_verif_user', 'blocked');
                $("#myModal").modal("hide");
            });

            //  Set up the timer, if inactive for x seconds block them
            $(document).idleTimer(parseInt(session.warningTimeout) - parseInt(parseInt(plat_param.inactive_duration) / 30));
        })(jQuery);


    </script>
    @yield('script')
</body>

</html>
