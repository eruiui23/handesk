@extends('auth.layout')

@section('body-class', 'hd-auth-page')

@push('styles')
    <link href="{{ asset('css/modern-auth.css') }}?v={{ filemtime(public_path('css/modern-auth.css')) }}" rel="stylesheet">
@endpush

@section('content')
<div class="hd-auth-center">
    <div class="hd-auth-theme-corner">
        <button
            type="button"
            id="hd-auth-theme-btn"
            class="hd-theme-btn"
            onclick="toggleAuthTheme()"
            title="Toggle theme"
            aria-label="Toggle light or dark theme"
        >
            <i class="fa fa-moon-o" id="hd-auth-theme-icon" aria-hidden="true"></i>
        </button>
    </div>

    <main class="hd-auth-card" aria-label="Sign in">
        <a href="{{ url('/') }}" class="hd-auth-brand" title="{{ config('app.name', 'Handesk') }}">
            <img src="{{ url('images/handesk_full.png') }}" alt="{{ config('app.name', 'Handesk') }}">
        </a>

        <h1 class="hd-auth-title">Sign in</h1>

        <form class="hd-auth-form" method="POST" action="{{ route('login') }}">
            {{ csrf_field() }}

            <div class="hd-field">
                <label for="email" class="hd-field-label">Email</label>
                <div class="hd-input-group">
                    <i class="fa fa-envelope-o hd-input-icon" aria-hidden="true"></i>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="hd-input{{ $errors->has('email') ? ' is-invalid' : '' }}"
                        value="{{ old('email') }}"
                        placeholder="you@company.com"
                        autocomplete="email"
                        required
                        autofocus
                    >
                </div>
                @if ($errors->has('email'))
                    <span class="hd-field-error" role="alert">{{ $errors->first('email') }}</span>
                @endif
            </div>

            <div class="hd-field">
                <div class="hd-field-header">
                    <label for="password" class="hd-field-label">Password</label>
                    <a class="hd-forgot-link" href="{{ route('password.request') }}">Forgot password?</a>
                </div>
                <div class="hd-input-group">
                    <i class="fa fa-lock hd-input-icon" aria-hidden="true"></i>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="hd-input hd-input-has-toggle{{ $errors->has('password') ? ' is-invalid' : '' }}"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                    <button
                        type="button"
                        id="hd-pw-toggle"
                        class="hd-pw-toggle"
                        aria-label="Show password"
                        title="Show password"
                    >
                        <i class="fa fa-eye" id="hd-pw-toggle-icon" aria-hidden="true"></i>
                    </button>
                </div>
                @if ($errors->has('password'))
                    <span class="hd-field-error" role="alert">{{ $errors->first('password') }}</span>
                @endif
            </div>

            <div class="hd-remember-row">
                <label class="hd-checkbox-label" for="remember">
                    <input
                        id="remember"
                        type="checkbox"
                        class="hd-checkbox"
                        name="remember"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="hd-submit-btn">Sign in</button>
        </form>
    </main>
</div>
@endsection

@push('scripts')
<script>
    function syncAuthThemeIcon() {
        var theme = document.documentElement.getAttribute('data-theme') || 'light';
        var icon = document.getElementById('hd-auth-theme-icon');
        if (icon) {
            icon.className = theme === 'dark' ? 'fa fa-sun-o' : 'fa fa-moon-o';
        }
    }

    function toggleAuthTheme() {
        var current = document.documentElement.getAttribute('data-theme') || 'light';
        var next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('handesk-theme', next);
        syncAuthThemeIcon();
    }

    document.addEventListener('DOMContentLoaded', function () {
        syncAuthThemeIcon();

        var pwInput = document.getElementById('password');
        var pwToggle = document.getElementById('hd-pw-toggle');
        var pwIcon = document.getElementById('hd-pw-toggle-icon');

        if (pwInput && pwToggle && pwIcon) {
            pwToggle.addEventListener('click', function () {
                var isPassword = pwInput.type === 'password';
                pwInput.type = isPassword ? 'text' : 'password';
                pwIcon.className = isPassword ? 'fa fa-eye-slash' : 'fa fa-eye';
                pwToggle.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                pwToggle.setAttribute('title', isPassword ? 'Hide password' : 'Show password');
            });
        }
    });
</script>
@endpush
