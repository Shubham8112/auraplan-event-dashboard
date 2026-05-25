@extends('layouts.app')

@section('title', 'Get Started | AuraPlan Luxury Event Organizer')

@section('content')
<div class="auth-page">
    <div class="glass-card auth-card animate-slide-in">
        <div class="auth-header">
            <h1>Begin Your Journey</h1>
            <p>Register as a planner to host your weddings and corporate galas.</p>
        </div>

        @if ($errors->any())
            <div class="toast-notification error" style="position: static; margin-bottom: 20px; width: 100%; min-width: 100%;">
                <div class="toast-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                <div class="toast-content">
                    <p class="toast-title">Registration Issues</p>
                    <ul class="toast-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" id="register-form-id">
            @csrf
            
            <div class="form-group">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" id="name" class="form-input" placeholder="e.g. Eleanor Vance" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-input" placeholder="e.g. eleanor@vanceevents.com" value="{{ old('email') }}" required>
            </div>

            <div class="form-group form-row">
                <div>
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-input" placeholder="••••••••" required>
                </div>
                <div>
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;" id="btn-register-submit-id">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Create Organizer Account
            </button>
        </form>

        <div class="auth-footer">
            <p>Already have an account? <a href="{{ route('login') }}" id="auth-switch-login-id">Sign In here</a></p>
        </div>
    </div>
</div>
@endsection
