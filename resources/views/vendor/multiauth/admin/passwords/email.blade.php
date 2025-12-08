@extends('multiauth::layouts.auth')
@section('content')
    <div class="card shadow-none">
        <div class="card-block">

            <div class="account-box">

                <div class="card-box shadow-none p-3">
                    <div class="p-2">
                        <div class="text-center">
                            <a class="logo2" href="{{ route('home') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="logo" height="80"></a>
                        </div>

                        <h4 class="font-size-18 mt-4 text-center" style=" color: #00a2de;">Reset {{ ucfirst(config('multiauth.prefix')) }} Password</h4>

                            @if (session('status'))
                                <div class="alert alert-success mt-4" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif

                            <form class="mt-4" method="POST" action="{{ route('admin.password.email') }}" aria-label="{{ __('Reset Admin Password') }}">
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
                                <div class="form-group row">
                                    <div class="col-12 text-right mt-3">
                                        <button type="submit" class="btn btn2 w-md waves-effect waves-light text-white">Send</button>
                                    </div>
                                </div>
                                {{--<div class="form-group row">
                                    <div class="col-sm-6 col-6 col-xs-6 text-right">
                                        <button type="submit" class="btn btn2 w-md waves-effect waves-light text-white">Send</button>
                                    </div>
                                    <div class="col-sm-6 col-6 col-xs-6 text-right mt-3">
                                        <a href="{{ route('login') }}" class="btn btn2 w-md waves-effect waves-light text-white">Login</a>
                                    </div>
                                </div>--}}
                            </form>

                            <div class="mt-2 pt-3 text-center">
                                Copyrights © <a href="https://www.indianschoolsalalah.com"><u><strong>Indian School Salalah</strong></u></a>. Sultanate of Oman All rights reserved.</span>
                            </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
{{--<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">Reset {{ ucfirst(config('multiauth.prefix')) }} Password</div>

                <div class="panel-body">
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif

                    <form method="POST" class="form-horizontal" action="{{ route('admin.password.email') }}" aria-label="{{ __('Reset Admin Password') }}">
                        {{ csrf_field() }}

                        <div class="form-group row">
                            <label for="email" class="col-md-4 control-label">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}"
                                    required> @if ($errors->has('email'))
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span> @endif
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Send Password Reset Link') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>--}}
@endsection
