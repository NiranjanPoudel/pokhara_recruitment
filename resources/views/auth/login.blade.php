@extends('layouts.app')
@section('content')
    <div class="container form-color">
        <form  id="target" class="form-signin" method="POST" action="{{ route('login') }}">
            {{ csrf_field() }}
            <div class="login-img">
                {{-- <img src="{{asset('image/logo.png')}}"> --}}
            </div>
            <h2 class="form-signin-heading">sign in now</h2>
            <div class="login-wrap">
                <input id="email" type="email" placeholder="User ID"
                    class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email"
                    value="{{ old('email') }}" required autofocus style="margin-bottom: 10px;">
                @if ($errors->has('email'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
                <input id="password" type="password" placeholder="Password"
                    class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>
                @if ($errors->has('password'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
                <div class="form-group" style="padding-top: 1em">
                    <label id="firstValue" style="font-size: 15px;">{{ rand(0, 10) }}</label>
                    <label style="font-size: 15px;">+</label>
                    <label style="font-size: 15px;" id="secondValue">{{ rand(0, 10) }}</label>
                    <label style="font-size: 15px;">=</label>
                    <input id="totalValue" name="totalValue" type="number" required
                        style="border: 1px solid #e3e3e3;border-radius: 4px;color: #565656;padding: 8px 12px;height: 40px;" />
                    <label><a onclick="return window.location.reload()" style="padding: 0.3em;"><i
                                class="fa fa-refresh"></i>
                        </a></label>
                </div>
                <label class="checkbox">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                        {{ old('remember') ? 'checked' : '' }}> Remember me
                </label>
                <div class="form-group">
                    <button type="button" class="btn btn-primary" id="submitBtn" style="width: 100%">LOGIN</button>
                </div>
            </div>
        </form>

    </div>

@endsection


