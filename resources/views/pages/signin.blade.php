<?php
$lang = Session::get('lang');
$stat = Session::get('status');
$backURL = null;

if(!$lang)
    $lang='fr';


if (isset($backURI))
    $backURL = $backURI;

if ($lang === 'fr')
    App::setLocale('fr')
?>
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
    <title> @lang('label.login')</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{asset('img/logos/'.$lang.'/logo-small.png')}}">

    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">

    <link rel="stylesheet" href="{{asset('plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/fontawesome/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>

<body class="account-page">

    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper">
                <div class="login-content">
                    <div class="login-userset">
                        <form action="{{url('login/store')}}" method="post">
                            @csrf
                            <div class="login-logo">
                                <img src="{{asset('img/logos/'.$lang.'/logo.png')}}" alt="img">
                            </div>
                            <div class="login-userheading">
                                <h3 id="loginText">Connectez Vous</h3>
                                <h4 id="explain">S'il vous plait connectez-vous</h4>
                            </div>
                            <div class="form-login">
                                <label id="title_id">Identifiant</label>
                                <div class="form-addons">
                                    <input type="text" placeholder="Entrez votre Identifiant" id="identifiant" name="identifiant">
                                    <img src="{{asset('img/icons/mail.svg')}}" alt="img">
                                </div>
                                @error('identifiant')
                                    <span class="invalid-feedback text-red" id="name_text" role="alert"></span>
                                @enderror
                            </div>
                            <div class="form-login">
                                <label id="title_pass">Mot de passe</label>
                                <div class="pass-group">
                                    <input type="password" class="pass-input" placeholder="Entrez votre mot de passe" id="password" name="password">
                                    <span class="fas toggle-password fa-eye-slash"></span>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback text-red" id="name_text" role="alert"></span>
                                @enderror
                            </div>
                            <div>
                                <div class="form-group">
                                    <label id="lang_text">Langue</label>
                                    <select class="form-control select" id="lang" name="lang">
                                        <option id="eng" value="eng" @if($lang=='eng') selected @endif> @lang('label.eng')</option>
                                        <option id="fr" value="fr" @if($lang=='fr') selected @endif> @lang('label.fr')</option>
                                    </select>
                                </div>
                            </div>

            @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{$message}}
                <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
            @elseif ($message = Session::get('danger'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{$message}}
                <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
            @elseif ($message = Session::get('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                {{$message}}
                <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
            @endif
            <div class="col-md-6">

                <input type="hidden" name="time" id="time">
                <input type="hidden" name="backURL" value="{{ $backURL }}">
                <input type="hidden" id="status" value="{{$stat}}">
            </div>
                            <div class="form-login">
                                <div class="alreadyuser">
                                    <h4><a href="forgetpassword.html" class="hover-a" id="forget_pass">Mot de passe oublié?</a></h4>
                                </div>
                            </div>
                            <div class="form-login">
                                <button class="btn btn-login" id="btn_id">@if ($backURL === null)
                                    @lang('label.login')
                                @else
                                    @lang('label.reconnect')
                                @endif</button>
                            </div>
                        </form>
                        <!-- <div class="signinform text-center">
                            <h4>Don’t have an account? <a href="signup.html" class="hover-a">Sign Up</a></h4>
                        </div>
                        <div class="form-setlogin">
                            <h4>Or sign up with</h4>
                        </div>
                        <div class="form-sociallink">
                            <ul>
                                <li>
                                    <a href="javascript:void(0);">
                                        <img src="assets/img/icons/google.png" class="me-2" alt="google">
                                        Sign Up using Google
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <img src="assets/img/icons/facebook.png" class="me-2" alt="google">
                                        Sign Up using Facebook
                                    </a>
                                </li>
                            </ul>
                        </div> -->
                    </div>
                </div>
                <div class="login-img">
                    <img src="{{asset('img/logos/'.$lang.'/logo.png')}}" alt="img">
                </div>
            </div>
        </div>
    </div>


    <script src="{{asset('js/jquery-3.6.0.min.js')}}"></script>

    <script src="{{asset('js/feather.min.js')}}"></script>

    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>

    <script src="{{asset('js/script.js')}}"></script>
    <script>
        $(document).ready(function () {


            let time_off_mins = new Date().getTimezoneOffset();
            time_off_mins = time_off_mins == 0 ? 0 : -time_off_mins;

            $('#time').val(time_off_mins);

            //console.log(parser.getResult());
            //console.log(time_off_mins);

            $('form').attr('autocomplete', 'off');


            // Used to set alerts automatic dismissal
            $(function () {
                setTimeout(function () {
                    $('.alert').alert('close');
                }, 5000);
            });
        });

        $('#lang').change(function () {
            if ($(this).val() === 'fr') {

                $('#identifiant').prop('placeholder', "Entrez votre identifiant");
                $('#password').prop('placeholder', "Entrez votre Mot de Passe");
                $('#eng').text('Anglais');
                $('#fr').text('French');
                $('#title_id').text('Identifiant');
                $('#title_pass').text('Mot de passe');
                $('#loginText').text("Connectez-Vous");
                $('#explain').text("S'il vous plait connectez-vous");
                $('#lang_text').text("Langue");
                $('#forget_pass').text("Mot de passe oublié?");
                $('#btn_id').text("S'identifier");
            } else {
                $('#identifiant').prop('placeholder', "Enter your identifiant");
                $('#btn_id').text("Login");
                $('#title_id').text('Identifiant');
                $('#password').prop('placeholder', "Enter your password");
                $('#eng').text('English');
                $('#fr').text('French');
                $('#title_id').text('Identifiant');
                $('#title_pass').text('Password');
                $('#loginText').text("Login");
                $('#explain').text("Please login to your account");
                $('#lang_text').text("Language");
                $('#forget_pass').text("Password forget ?");
            }
        });

        let status = $('#status').val();

        if (status === 'lock') {
          $('#logBtn').prop('disabled', true);
          $('#name').prop('disabled', true);
          $('#password').prop('disabled', true);
          $('#lang').prop('disabled', true);

          let timer = new easytimer.Timer();
          timer.start({countdown: true, startValues: {seconds: 30}});

          $('#countDown .counter').html(timer.getTimeValues().toString(['seconds']));
          $('#countDown .sinplur').html('s');

          timer.addEventListener('secondsUpdated', function (e) {
              $('#countDown .counter').html(timer.getTimeValues().toString(['seconds']));
              if (parseInt(timer.getTimeValues().toString(['seconds'])) < 10) {
                $('#countDown .sinplur').html('');
              }
          });

          timer.addEventListener('targetAchieved', function (e) {
              location.reload();
            //   $('#logBtn').attr('disabled', false);
            //   $('#name').attr('disabled', false);
            //   $('#password').attr('disabled', false);
            //   $('#lang').attr('disabled', false);
            //   $('#countDown').hide();
          });
        }

        let name = $('#name');
        let password = $('#password');

        name.on('keyup', function () {
            $('#name_text').text('');
        });
        password.on('keyup', function () {
            $('#password_text').text('');
        });

        $('#lang').change(function () {
            if ($(this).val() === 'fr') {
                name.prop('placeholder', "Noms");
                password.prop('placeholder', "Mot de Passe");
                $('#eng').text('Anglais');
                $('#fr').text('Français');
                $('#loginText').text("S'identifier");
            } else {
                name.prop('placeholder', "Name");
                password.prop('placeholder', "Password");
                $('#eng').text('English');
                $('#fr').text('French');
                $('#loginText').text("Login");
            }
        });

        // $(document).on('change', '#lang', function () {
        // location.href = 'lang/' + $(this).val();
        // if ($(this).val() === 'fr') {
        //     $('#headText').text('S\'identifier');
        //     name.attr('placeholder', 'Noms');
        //     password.attr('placeholder', 'Mot de passe');
        //     $('#engText').text('Anglais');
        //     $('#frText').text('Français');
        //     $('#loginText').text('Connexion');
        // } else {
        //     $('#headText').text('Login');
        //     name.attr('placeholder', 'Names');
        //     password.attr('placeholder', 'Password');
        //     $('#engText').text('English');
        //     $('#frText').text('French');
        //     $('#loginText').text('Sign In');
        // }
        // });
    </script>

</body>

</html>
