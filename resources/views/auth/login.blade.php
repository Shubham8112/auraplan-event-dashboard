@extends('layouts.app')

@section('title', 'Log In | AuraPlan Luxury Event Organizer')

@section('content')
<div class="auth-page">
    <div class="glass-card auth-card animate-slide-in">
        <div class="auth-header">
            <h1>Welcome Back</h1>
            <p>Sign in to coordinate your magnificent moments.</p>
        </div>

        @if ($errors->has('email') || $errors->has('password'))
            <div class="toast-notification error" style="position: static; margin-bottom: 20px; width: 100%; min-width: 100%;">
                <div class="toast-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                <div class="toast-content">
                    <p class="toast-title">Access Denied</p>
                    <p class="toast-message">{{ $errors->first('email') ?: $errors->first('password') }}</p>
                </div>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" id="login-form-id">
            @csrf
            
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-input" placeholder="e.g. planner@auraplan.com" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-input" placeholder="••••••••" required>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-bottom: 24px;">
                <input type="checkbox" name="remember" id="remember" style="accent-color: var(--color-gold); cursor: pointer; width: 16px; height: 16px;">
                <label for="remember" style="color: var(--color-text-secondary); font-size: 14px; cursor: pointer; user-select: none;">Keep me signed in for 30 days</label>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 12px;" id="btn-login-submit-id">
                <i class="fa-solid fa-circle-chevron-right"></i> Enter AuraPlan
            </button>
        </form>

        <div class="auth-footer">
            <p>New to AuraPlan? <a href="{{ route('register') }}" id="auth-switch-register-id">Create your account</a></p>
        </div>
    </div>
</div>
@endsection
