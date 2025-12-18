@extends('layouts.app')

@section('title', 'Reset Password - Diary Journal')

@section('content')
<div style="max-width: 28rem; margin: 0 auto;">
    <div class="card" style="padding: 2rem;">
        <h1 style="text-align: center; margin-bottom: 1rem; font-size: 2rem; color: var(--primary-color);">
            🔐 Create New Password
        </h1>
        
        <p style="text-align: center; opacity: 0.8; margin-bottom: 2rem;">
            Enter your new password below to complete the reset process.
        </p>
        
        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email -->
            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                    Email Address
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email', $request->email) }}"
                    required 
                    autocomplete="email"
                    readonly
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
                    autocomplete="new-password"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--bg-color); color: var(--text-color); box-sizing: border-box; font-size: 1rem;"
                />
                @error('password')
                    <span style="color: #F56565; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                        {{ $message }}
                    </span>
                @enderror
                <p style="font-size: 0.875rem; color: var(--text-color); opacity: 0.7; margin-top: 0.25rem;">
                    At least 8 characters with uppercase, lowercase, number, and symbol
                </p>
            </div>

            <!-- Confirm Password -->
            <div style="margin-bottom: 1.5rem;">
                <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                    Confirm Password
                </label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required 
                    autocomplete="new-password"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--bg-color); color: var(--text-color); box-sizing: border-box; font-size: 1rem;"
                />
                @error('password_confirmation')
                    <span style="color: #F56565; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                style="width: 100%; background-color: var(--primary-color); color: white; padding: 0.75rem; border: none; border-radius: 0.375rem; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background-color 0.2s;"
                onmouseover="this.style.backgroundColor='var(--primary-dark)'"
                onmouseout="this.style.backgroundColor='var(--primary-color)'"
            >
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
