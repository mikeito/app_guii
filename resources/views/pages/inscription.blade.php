
@php


@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="POS - Bootstrap Admin Template">
    <meta name="keywords"
        content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
    <meta name="author" content="Dreamguys - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>GUII | Inscription</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{asset('img/logos/fr/logo.png')}}">

    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">

    <link rel="stylesheet" href="{{asset('css/animate.css')}}">

    <link rel="stylesheet" href="{{asset('plugins/select2/css/select2.min.css')}}">

    <link rel="stylesheet" href="{{asset('css/dataTables.bootstrap4.min.css')}}">

    <link rel="stylesheet" href="{{asset('plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/fontawesome/css/all.min.css')}}">

    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>

<body>
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <div class="main-wrapper">

<div class="header">

    <div class="header-left active">
        <a href="index.html" class="logo">
            <img src="{{asset('img/logos/fr/logo.png')}}" alt="">
        </a>
        <a href="index.html" class="logo-small">
            <img src="{{asset('img/logos/fr/logo-small.png')}}" alt="">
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


                @if(Session::get('locale')=="fr")

                <img src="{{asset('img/flags/fr.png')}}" alt="" height="20">
                @else

                <img src="{{asset('img/flags/us1.png')}}" alt="" height="20">
                @endif
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a href="{{ url('lang/eng') }}" class="dropdown-item">
                    <img src="{{asset('img/flags/us.png')}}" alt="" height="16"> English
                </a>
                <a href="{{ url('lang/fr') }}" class="dropdown-item">
                    <img src="{{asset('img/flags/fr.png')}}" alt="" height="16"> Français
                </a>

            </div>
        </li>





    </ul>
</div>
<div class="page-wrapper">
    @if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <h4>@lang('inscription.success')</h4>
        {{$message}}
        <button type="button" class="btn-close" data-bs-dismiss="alert"
            aria-label="Close"></button>
    </div>
    @elseif ($message = Session::get('danger'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h4>@lang('inscription.error_message')</h4>
        {{$message}}
        <button type="button" class="btn-close" data-bs-dismiss="alert"
            aria-label="Close"></button>
    </div>
    @elseif ($message = Session::get('warning'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <h4>@lang('inscription.alert')</h4>
        {{$message}}
        <button type="button" class="btn-close" data-bs-dismiss="alert"
            aria-label="Close"></button>
    </div>
    @endif
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>@lang('inscription.become_user')</h4>
                <h6>@lang('inscription.register')</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{url('/inscription/store')}}" method="post" class="was-validated">
                    @csrf
                    <div class="row">
                        <div class="form-group col-6">
                            <label>@lang('label.date') <span class="text-red"></span></label>
                            <input type="date" class="form-control" name="date" id="date">

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label class="form-label">@lang('inscription.full_name') <span class="text-red">*</span></label>
                                <input type="text" name="nom" class="form-control" required>

                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.home_headquarters') <span class="text-red">*</span></label>
                                <input type="text" class="form-control" name="dom_sie" required>
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.gender') <span class="text-red">*</span></label>
                                <select class="form-select" name="sexe" id="sexe" required>
                                    <option value="">@lang('inscription.select_gender')</option>
                                    <option value="M">@lang('inscription.male')</option>
                                    <option value="F">@lang('inscription.female')</option>
                                    <option value="G">@lang('inscription.group')</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>@lang('inscription.phone') <span class="text-red">*</span></label>
                                <input type="number" name="telephone" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.phone') 2<span class="text-red">*</span></label>
                                <input type="number" name="telephone" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.activity_sector')<span class="text-red">*</span></label>
                                <select class="form-select" required name="secteur" id="secteur">
                                    <option value="">@lang('inscription.select_sector')</option>
                                    @foreach ($secteurs as $secteur)
                                    <option value="{{$secteur->id_secteur}}">{{$secteur->libelle}}</option>

                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>@lang('inscription.cni_rccm') <span class="text-red">*</span></label>
                                <input type="text" required name="cni_rccm" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.cni_location') <span class="text-red">*</span></label>
                                <input type="text" name="lieu_cni_rccm">
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.leader') <span class="text-red">*</span></label>
                                <input type="text" name="dirigeant">
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.website') <span class="text-red">*</span></label>
                                <input type="text" name="site_web">
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label>@lang('inscription.address') <span class="text-red">*</span></label>
                                <input name="adresse" type="text">
                            </div>

                            <div class="form-group">
                                <label>@lang('inscription.legal_nature') <span class="text-red">*</span></label>
                                <select class="select" name="nat_jur" id="nat_jur">
                                    <option>@lang('inscription.select_nature')</option>
                                    <option value="SARL">@lang('inscription.sarl')</option>
                                    <option value="SA">@lang('inscription.sa')</option>
                                    <option value="UP">@lang('inscription.up')</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>@lang('inscription.legal_nature') <span class="text-red">*</span></label>
                                <select class="select" name="genre" id="genre">
                                    <option>@lang('inscription.select_nature')</option>
                                    <option value="P">@lang('inscription.physical')</option>
                                    <option value="M">@lang('inscription.moral')</optionv>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.phone') <span class="text-red">*</span></label>
                                <input type="number" name="telephone2" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.phone') 2<span class="text-red">*</span></label>
                                <input type="number" name="telephone" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.email') <span class="text-red">*</span></label>
                                <input type="text" name="email">
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.nationality') <span class="text-red">*</span></label>
                                <input type="text" name="nation">
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.cni_date') <span class="text-red">*</span></label>
                                <input type="date" name="date_cni_rccm" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>@lang('inscription.nui') <span class="text-red">*</span></label>
                                <input type="text" name="nui">
                            </div>


                        </div>


                        <div class="col-lg-12 float-end">
                            <button class="btn btn-submit me-2">@lang('inscription.save')</button>
                            <button class="btn btn-cancel">@lang('inscription.cancel')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
</div>


    <script src="{{asset('js/jquery-3.6.0.min.js')}}"></script>

    <script src="{{asset('js/feather.min.js')}}"></script>

    <script src="{{asset('js/jquery.slimscroll.min.js')}}"></script>

    <script src="{{asset('js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('js/dataTables.bootstrap4.min.js')}}"></script>

    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>

    <script src="{{asset('plugins/select2/js/select2.min.js')}}"></script>

    <script src="{{asset('plugins/sweetalert/sweetalert2.all.min.js')}}"></script>
    <script src="{{asset('plugins/sweetalert/sweetalerts.min.js')}}"></script>

    <script src="{{asset('js/script.js')}}"></script>

    <script>
            $('#nat_jur').change(function(){

                if($(this).val() == 'UP'){
                    let line1 ='<option value="M">Masculin</option><option value="F">Féminin</option>';
                    let line2='<option value="P">Physique</option>';

                    $('#sexe').empty();
                    $('#genre').empty();

                    $('#sexe').append(line1);
                    $('#genre').append(line2);
                }
                if($(this).val() == 'SA' || $(this).val() == 'SARL'){
                    let line1 ='<option value="G">Groupe</option>';
                    let line2='<option value="M">Morale</option>';

                    $('#sexe').empty();
                    $('#genre').empty();

                    $('#sexe').append(line1);
                    $('#genre').append(line2);
                }
            })
    </script>
</body>

</html>
