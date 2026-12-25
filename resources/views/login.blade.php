@extends('layouts.app')

@section('title', 'Login · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 d-flex align-items-center py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-8">
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
                    <div class="text-center mb-4">
                        <div class="register-card-icon mb-3">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <h2 class="fw-bold text-white mb-2">Welcome Back</h2>
                        <p class="text-orchid-light mb-0">Sign in to access your restaurant and NGO rescue dashboard.</p>
                    </div>

                    <div class="register-steps d-flex justify-content-between gap-3 mb-4">
                        <div class="register-step active text-center py-3 flex-fill">
                            <span>1</span>
                            <small>Login</small>
                        </div>
                        <div class="register-step text-center py-3 flex-fill">
                            <span>2</span>
                            <small>Verify</small>
                        </div>
                        <div class="register-step text-center py-3 flex-fill">
                            <span>3</span>
                            <small>Access</small>
                        </div>
                    </div>

                    <h3 class="h5 text-white mb-3">Enter your credentials</h3>

                    @if (session('success'))
                        <div class="alert alert-success border-0 rounded-3" role="status">{{ session('success') }}</div>
                    @endif
                    @if (session('status'))
                        <div class="alert alert-success border-0 rounded-3" role="status">{{ session('status') }}</div>
                    @endif

                    <form action="{{ route('login.submit') }}" method="POST" class="register-form" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-orchid-light">Email Address or Admin ID</label>
                            <div class="input-group input-group-dark">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input name="email" type="text" class="form-control form-control-dark" placeholder="jane@example.com or Admin" value="{{ old('email') }}" aria-label="Email Address or Admin ID">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-orchid-light">Password</label>
                            <div class="input-group input-group-dark">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input id="login-password" name="password" type="password" class="form-control form-control-dark" placeholder="Your password" aria-label="Password">
                                <button type="button" class="input-group-text input-group-action password-visibility-toggle" data-toggle-password="login-password" aria-label="Show password" aria-pressed="false">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <a href="{{ route('password.request') }}" class="d-block text-end text-orchid-light small mb-3">Forgot your password?</a>
                        <button type="submit" class="btn btn-orchid btn-lg w-100 rounded-pill mb-3">Sign In</button>
                        <p class="text-center text-orchid-light small mb-0">Need an account? <a href="{{ route('register') }}" class="text-orchid text-decoration-none">Register</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
