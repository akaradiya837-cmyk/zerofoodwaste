@extends('layouts.app')

@section('title', 'Register · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 d-flex align-items-center py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-8">
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
                    <div class="text-center mb-4">
                        <div class="register-card-icon mb-3">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <h2 class="fw-bold text-white mb-2">ZeroFoodWaste</h2>
                        <p class="text-orchid-light mb-0">Join the movement toward sustainable restaurant surplus recovery.</p>
                    </div>

                    <div class="register-steps d-flex justify-content-between gap-3 mb-4">
                        <div class="register-step active text-center py-3 flex-fill">
                            <span>1</span>
                            <small>Account</small>
                        </div>
                        <div class="register-step text-center py-3 flex-fill">
                            <span>2</span>
                            <small>Role</small>
                        </div>
                        <div class="register-step text-center py-3 flex-fill">
                            <span>3</span>
                            <small>Verify</small>
                        </div>
                    </div>

                    <h3 class="h5 text-white mb-3">Create your account</h3>

                    @if (session('success'))
                        <div class="alert alert-success border-0 rounded-3" role="status">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('register.submit') }}" method="POST" class="register-form" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-orchid-light">Full Name</label>
                            <div class="input-group input-group-dark">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input name="name" type="text" class="form-control form-control-dark" placeholder="Jane Doe" value="{{ old('name') }}" aria-label="Full Name">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-orchid-light">Email Address</label>
                            <div class="input-group input-group-dark">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input name="email" type="email" class="form-control form-control-dark" placeholder="jane@example.com" value="{{ old('email') }}" aria-label="Email Address">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-orchid-light">Password</label>
                            <div class="input-group input-group-dark">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <span id="password-strength-indicator" class="input-group-text password-strength-indicator d-none" aria-hidden="true">
                                    <i class="fas fa-check"></i>
                                </span>
                                <input id="registration-password" name="password" type="password" class="form-control form-control-dark" placeholder="At least 8 characters" aria-label="Password" aria-describedby="password-strength">
                                <button type="button" class="input-group-text input-group-action password-visibility-toggle" data-toggle-password="registration-password" aria-label="Show password" aria-pressed="false">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div class="form-text text-orchid-light">Use at least 8 characters, including uppercase and lowercase letters, a number, and a symbol.</div>
                            <p id="password-strength" class="password-strength d-none" aria-live="polite"></p>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-orchid-light">Confirm Password</label>
                            <input name="password_confirmation" type="password" class="form-control form-control-dark" aria-label="Confirm Password">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-orchid-light">Account Type</label>
                            <select id="user_type" name="user_type" class="form-control form-control-dark">
                                <option value="restaurant" @selected(old('user_type', 'restaurant') === 'restaurant')>Restaurant</option>
                                <option value="organization" @selected(old('user_type') === 'organization')>Organization / NGO</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-orchid btn-lg w-100 rounded-pill mb-3">Create Account</button>
                        <p class="text-center text-orchid-light small mb-0">Already registered? <a href="{{ route('login') }}" class="text-orchid text-decoration-none">Login</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
    <style>
        .password-strength {
            margin: 0.5rem 0 0;
            font-size: 0.875rem;
        }

        .password-strength--low {
            color: #dc3545;
        }

        .password-strength--medium {
            color: #ffc107;
        }

        .password-strength--strong {
            color: #198754;
        }

        .input-group-dark .password-strength-indicator.password-strength--low {
            color: #dc3545;
        }

        .input-group-dark .password-strength-indicator.password-strength--medium {
            color: #ffc107;
        }

        .input-group-dark .password-strength-indicator.password-strength--strong {
            color: #198754;
        }
    </style>
@endpush

@push('scripts')
    <script>
        (() => {
            const passwordInput = document.getElementById('registration-password');
            const strengthIndicator = document.getElementById('password-strength');
            const strengthIcon = document.getElementById('password-strength-indicator');

            if (!passwordInput || !strengthIndicator || !strengthIcon) {
                return;
            }

            passwordInput.addEventListener('input', () => {
                const password = passwordInput.value;
                const criteria = [
                    password.length >= 8,
                    /[a-z]/.test(password) && /[A-Z]/.test(password),
                    /\d/.test(password),
                    /[^A-Za-z0-9]/.test(password),
                ];
                const matchedCriteria = criteria.filter(Boolean).length;
                const strengthClasses = ['password-strength--low', 'password-strength--medium', 'password-strength--strong'];

                strengthIndicator.classList.remove('d-none', ...strengthClasses);
                strengthIcon.classList.remove('d-none', ...strengthClasses);

                if (!password) {
                    strengthIndicator.classList.add('d-none');
                    strengthIcon.classList.add('d-none');
                    strengthIndicator.textContent = '';
                    return;
                }

                if (matchedCriteria === criteria.length) {
                    strengthIndicator.classList.add('password-strength--strong');
                    strengthIcon.classList.add('password-strength--strong');
                    strengthIndicator.textContent = 'Strong password';
                } else if (matchedCriteria >= 2) {
                    strengthIndicator.classList.add('password-strength--medium');
                    strengthIcon.classList.add('password-strength--medium');
                    strengthIndicator.textContent = 'Medium password';
                } else {
                    strengthIndicator.classList.add('password-strength--low');
                    strengthIcon.classList.add('password-strength--low');
                    strengthIndicator.textContent = 'Low password';
                }
            });
        })();
    </script>
@endpush
