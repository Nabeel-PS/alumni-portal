@extends('multiauth::layouts.auth')
@section('content')
    <div class="card shadow-none mb-0">
        <div class="card-block">

            <div class="account-box">

                <div class="card-box shadow-none p-2">
                    <div class="p-2">
                        <div class="text-center">
                            <a class="logo2" href="{{ route('home') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="logo" height="80"></a>
                            <h4 class="font-size-18 mt-4 text-center" style=" color: #00a2de;">ADMIN PORTAL</h4>

                        </div>
                        @if (session('error'))
                            <div class="alert alert-danger mt-4" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                            <form class="mt-3" method="POST" action="{{ route('admin.login.post') }}" aria-label="{{ __('Admin Login') }}">
                                {{ csrf_field() }}

                                <div class="form-group {{ $errors->has('email') ? ' has-error' : '' }}">
                                    <label for="username">Email ID</label>
                                    <input type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" id="username" placeholder="Enter Email" name="email" value="{{ old('email') }}" required autofocus>
                                    @if ($errors->has('email'))
                                        <span class="help-block">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                                    @endif
                                </div>

                                <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                                    <label for="userpassword">Password</label>
                                    <input type="password" class="form-control {{ $errors->has('password') ? ' is-invalid' : '' }}"
                                           name="password" required id="userpassword" placeholder="Enter password">
                                    @if ($errors->has('password'))
                                        <span class="help-block">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                                    @endif
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <div class="custom-control custom-checkbox pb-0">
                                            <input type="checkbox" class="custom-control-input" id="customControlInline" name="remember" id="remember"
                                                {{ old( 'remember') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="customControlInline">Remember Me</label>
                                        </div>
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6 col-6 col-xs-6">
                                        <button type="submit" class="btn btn2 w-md waves-effect waves-light">Log In</button>
                                    </div>
                                    {{--<div class="col-sm-6 col-6 col-xs-6 text-right">
                                        <a href="{{ route('admin.password.request') }}" class="btn btn2 w-md waves-effect waves-light" type="submit">Register</a>
                                    </div>--}}
                                </div>

                                <div class="form-group mt-2 mb-0 row">
                                    <div class="col-12">
                                        <a href="{{ route('admin.password.request') }}"><i class="mdi mdi-lock"></i> Forgot Password?</a>
                                    </div>
                                </div>

                            </form>

                            <div class="mt-2 pt-3 text-center foot2">
                                Copyrights © <a href="https://www.indianschoolsalalah.com"><u><strong>Indian School Salalah</strong></u></a>. Sultanate of Oman All rights reserved.</span>
                            </div>
{{--<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">{{ ucfirst(config('multiauth.prefix')) }} Login</div>

                <div class="panel-body">
                    <form class="form-horizontal" method="POST" action="{{ route('admin.login') }}" aria-label="{{ __('Admin Login') }}">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                    name="email" value="{{ old('email') }}" required autofocus>
                                @if ($errors->has('email'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-4 control-label">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                    name="password" required>
                                @if ($errors->has('password'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-8 col-md-offset-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                        {{ old( 'remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    Login
                                </button>

                                <a class="btn btn-link" href="{{ route('admin.password.request') }}">
                                    Forgot Your Password?
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>--}}
@endsection
