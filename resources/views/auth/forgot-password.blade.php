@extends('layouts.app')

@section('title', 'Forgot Password - Diary Journal')

@section('content')
<div style="max-width: 28rem; margin: 0 auto;">
    <div class="card" style="padding: 2rem;">
        <h1 style="text-align: center; margin-bottom: 1rem; font-size: 2rem; color: var(--primary-color);">
            🔐 Reset Password
        </h1>
        
        <p style="text-align: center; opacity: 0.8; margin-bottom: 2rem;">
            Forgot your password? No problem. Just let us know your email address and we'll send you a password reset link.
        </p>
        
        @if (session('status'))
            <div style="background-color: #48BB78; color: white; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1rem;">
                {{ session('status') }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            
            <!-- Email -->
            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                    Email Address
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    required 
                    autocomplete="email"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--bg-color); color: var(--text-color); box-sizing: border-box; font-size: 1rem;"
                />
                @error('email')
                    <span style="color: #F56565; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                style="width: 100%; background-color: var(--primary-color); color: white; padding: 0.75rem; border: none; border-radius: 0.375rem; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background-color 0.2s; margin-bottom: 1rem;"
                onmouseover="this.style.backgroundColor='var(--primary-dark)'"
                onmouseout="this.style.backgroundColor='var(--primary-color)'"
            >
                Send Reset Link
            </button>

            <!-- Back to Login Link -->
            <div style="text-align: center;">
                <a href="{{ route('login') }}" style="color: var(--primary-color); text-decoration: none;">
                    Back to Login
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
