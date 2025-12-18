@extends('layouts.app')

@section('title', 'Home - Diary Journal')

@section('content')
<div style="max-width: 48rem; margin: 0 auto; text-align: center;">
    <h1 style="font-size: 3rem; margin-bottom: 1rem; color: var(--primary-color);">
        📔 Welcome to Diary Journal
    </h1>
    <p style="font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.8;">
        Your personal space for thoughts, memories, and reflections
    </p>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin: 3rem 0;">
        <div class="card">
            <div style="font-size: 2.5rem; margin-bottom: 1rem;">🔒</div>
            <h3 style="margin-bottom: 1rem;">Private & Secure</h3>
            <p>Your thoughts are yours alone. We use encryption to keep your diary entries secure.</p>
        </div>
        
        <div class="card">
            <div style="font-size: 2.5rem; margin-bottom: 1rem;">🎨</div>
            <h3 style="margin-bottom: 1rem;">Beautiful Interface</h3>
            <p>Enjoy a clean, modern design with dark/light mode for comfortable writing anytime.</p>
        </div>
        
        <div class="card">
            <div style="font-size: 2.5rem; margin-bottom: 1rem;">🏷️</div>
            <h3 style="margin-bottom: 1rem;">Organize with Tags</h3>
            <p>Categorize your entries with tags and moods to easily find what you're looking for.</p>
        </div>
    </div>
    
    @guest
        <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem;">
            <a href="{{ route('login') }}" class="btn-primary" style="padding: 0.75rem 2rem;">Login</a>
            <a href="{{ route('register') }}" 
               class="nav-link" 
               style="padding: 0.75rem 2rem; border: 2px solid var(--primary-color);">
                Register
            </a>
        </div>
    @else
        <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem;">
            <a href="{{ route('diaries.create') }}" class="btn-primary" style="padding: 0.75rem 2rem;">
                ✍️ Write Your First Entry
            </a>
            <a href="{{ route('dashboard') }}" class="nav-link" style="padding: 0.75rem 2rem;">
                Go to Dashboard
            </a>
        </div>
    @endguest
</div>
@endsection