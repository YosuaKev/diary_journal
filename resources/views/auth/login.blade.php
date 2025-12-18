@extends('layouts.app')

@section('title', 'Login - Diary Journal')

@section('content')
<div style="max-width: 28rem; margin: 0 auto;">
    <div class="card" style="padding: 2rem;">
        <h1 style="text-align: center; margin-bottom: 2rem; font-size: 2rem; color: var(--primary-color);">
            📔 Welcome Back
        </h1>
        
        <form method="POST" action="{{ route('login') }}">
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

            <!-- Password -->
            <div style="margin-bottom: 1.5rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                    Password
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    autocomplete="current-password"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--bg-color); color: var(--text-color); box-sizing: border-box; font-size: 1rem;"
                />
                @error('password')
                    <span style="color: #F56565; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Remember Me -->
            <div style="margin-bottom: 1.5rem; display: flex; align-items: center;">
                <input 
                    type="checkbox" 
                    id="remember" 
                    name="remember" 
                    {{ old('remember') ? 'checked' : '' }}
                    style="width: 1rem; height: 1rem; cursor: pointer;"
                />
                <label for="remember" style="margin-left: 0.5rem; cursor: pointer;">
                    Remember me
                </label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                style="width: 100%; background-color: var(--primary-color); color: white; padding: 0.75rem; border: none; border-radius: 0.375rem; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background-color 0.2s; margin-bottom: 1rem;"
                onmouseover="this.style.backgroundColor='var(--primary-dark)'"
                onmouseout="this.style.backgroundColor='var(--primary-color)'"
            >
                Sign In
            </button>

            <!-- Forgot Password Link -->
            @if (Route::has('password.request'))
                <div style="text-align: center; margin-bottom: 1rem;">
                    <a href="{{ route('password.request') }}" style="color: var(--primary-color); text-decoration: none;">
                        Forgot your password?
                    </a>
                </div>
            @endif

            <!-- Register Link -->
            <div style="text-align: center; padding-top: 1rem; border-top: 1px solid var(--border-color);">
                <p style="margin: 0; margin-bottom: 0.5rem;">
                    Don't have an account?
                </p>
                <a href="{{ route('register') }}" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
                    Create one now
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
