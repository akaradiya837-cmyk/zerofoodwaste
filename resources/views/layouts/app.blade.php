<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ZeroFoodWaste · Sustainable Sharing')</title>
    
    <!-- Bootstrap 5 + Tailwind + Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Custom Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            color: #dc3545 !important;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @include('nav')
    
    <main>
        @yield('content')
    </main>
    
    @include('footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const validationErrors = @json($errors->getMessages());
            const normalizeName = (name) => name.replace(/\[\]/g, '').replace(/\[(\d+)\]/g, '.$1');

            for (const toggle of document.querySelectorAll('.password-visibility-toggle')) {
                toggle.addEventListener('click', () => {
                    const passwordInput = document.getElementById(toggle.dataset.togglePassword);
                    const icon = toggle.querySelector('i');

                    if (!passwordInput || !icon) {
                        return;
                    }

                    const isVisible = passwordInput.type === 'text';
                    passwordInput.type = isVisible ? 'password' : 'text';
                    toggle.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
                    toggle.setAttribute('aria-pressed', String(!isVisible));
                    icon.classList.toggle('fa-eye', isVisible);
                    icon.classList.toggle('fa-eye-slash', !isVisible);
                });
            }

            for (const form of document.forms) {
                form.noValidate = true;

                for (const field of form.elements) {
                    if (!field.name) {
                        continue;
                    }

                    const normalizedName = normalizeName(field.name);
                    const errorKey = Object.keys(validationErrors).find((key) =>
                        key === field.name || key === normalizedName || key.startsWith(`${normalizedName}.`)
                    );

                    if (!errorKey) {
                        continue;
                    }

                    field.classList.add('is-invalid');
                    if (field.parentElement.querySelector('.invalid-feedback')) {
                        continue;
                    }

                    const feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback d-block';
                    feedback.textContent = validationErrors[errorKey][0];
                    const fieldContainer = field.closest('.input-group') || field;
                    fieldContainer.insertAdjacentElement('afterend', feedback);
                }
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
