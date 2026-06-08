<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-white.png') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/vendor/bootstrap/css/bootstrap.min.css') }}">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <!-- Material Design Iconic Font CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/fonts/iconic/css/material-design-iconic-font.min.css') }}">
    <!-- Animate CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/vendor/animate/animate.css') }}">
    <!-- Hamburgers CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/vendor/css-hamburgers/hamburgers.min.css') }}">
    <!-- Animsition CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/vendor/animsition/css/animsition.min.css') }}">
    <!-- Select2 CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/vendor/select2/select2.min.css') }}">
    <!-- Daterangepicker CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/vendor/daterangepicker/daterangepicker.css') }}">
    <!-- Utility CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/css/util.css') }}">
    <!-- Main CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/css/main.css') }}">
</head>
<body>

    <div class="limiter">
        <div class="container-login100" style="background-image: url('{{ asset('login/images/bg-01.jpg') }}');">
            <div class="wrap-login100 p-l-55 p-r-55 p-t-65 p-b-54">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <span class="login100-form-title p-b-49">
                        Reset Password
                    </span><br><br><br><br>

                    <span class="label-input100">Email</span>
					<div class="wrap-input100 validate-input m-b-16" data-validate="Please enter email">
						<x-text-input id="email" class="input100 block mt-1 w-full" type="email" name="email" :value="$request->email ?? old('email')" readonly required autofocus />
						<x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
					</div>
					<span class="focus-input100" data-symbol="&#xf206;"></span>

                    <span class="label-input100">Password</span>
                    <div class="wrap-input100 validate-input m-b-16" data-validate="Please enter password">
                        <x-text-input id="password" class="input100 block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                    </div>
                    <span class="focus-input100" data-symbol="&#xf206;"></span>

                    <span class="label-input100">Confirm Password</span>
                    <div class="wrap-input100 validate-input m-b-16" data-validate="Please enter password confirmation">
                        <x-text-input id="password_confirmation" class="input100 block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger" />
                    </div>
                    <span class="focus-input100" data-symbol="&#xf206;"></span>

                    <div class="container-login100-form-btn">
                        <div class="wrap-login100-form-btn">
                            <div class="login100-form-bgbtn"></div>
                            <button class="login100-form-btn">
                                Reset Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="dropDownSelect1"></div>

    <!-- jQuery -->
    <script src="{{ asset('login/vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <!-- Animsition JS -->
    <script src="{{ asset('login/vendor/animsition/js/animsition.min.js') }}"></script>
    <!-- Bootstrap JS -->
    <script src="{{ asset('login/vendor/bootstrap/js/popper.js') }}"></script>
    <script src="{{ asset('login/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <!-- Select2 JS -->
    <script src="{{ asset('login/vendor/select2/select2.min.js') }}"></script>
    <!-- Daterangepicker JS -->
    <script src="{{ asset('login/vendor/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ asset('login/vendor/daterangepicker/daterangepicker.js') }}"></script>
    <!-- Countdown Time JS -->
    <script src="{{ asset('login/vendor/countdowntime/countdowntime.js') }}"></script>
    <!-- Main JS -->
    <script src="{{ asset('login/js/main.js') }}"></script>

</body>
</html>
