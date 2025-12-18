@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 style="font-size: 2rem; margin-bottom: 2rem;">Dashboard</h1>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <h3 style="margin-bottom: 0.5rem;">Total Entries</h3>
        <p style="font-size: 2rem; font-weight: bold; color: var(--primary-color);">
            {{ Auth::user()->diaries()->count() }}
        </p>
    </div>
    
    <div class="card">
        <h3 style="margin-bottom: 0.5rem;">This Month</h3>
        <p style="font-size: 2rem; font-weight: bold; color: var(--secondary-color);">
            {{ Auth::user()->diaries()->whereMonth('date', now()->month)->count() }}
        </p>
    </div>
    
    <div class="card">
        <h3 style="margin-bottom: 0.5rem;">Private Entries</h3>
        <p style="font-size: 2rem; font-weight: bold; color: #ED64A6;">
            {{ Auth::user()->diaries()->where('is_private', true)->count() }}
        </p>
    </div>
</div>

<h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Recent Entries</h2>

<div class="card">
    @forelse(Auth::user()->diaries()->latest()->take(5)->get() as $diary)
        <div style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                <h4 style="margin: 0;">
                    <a href="{{ route('diaries.show', $diary) }}" 
                       style="text-decoration: none; color: var(--text-color);">
                        {{ $diary->title }}
                    </a>
                </h4>
                <span class="mood-badge">{{ $diary->mood_emoji }} {{ $diary->mood }}</span>
            </div>
            <p style="margin: 0; opacity: 0.8; font-size: 0.875rem;">
                {{ \Carbon\Carbon::parse($diary->date)->format('M d, Y') }}
                @if($diary->is_private)
                    <span style="color: #ED64A6; margin-left: 0.5rem;">🔒 Private</span>
                @endif
            </p>
            <div style="margin-top: 0.5rem;">
                @foreach($diary->tags ?? [] as $tag)
                    <span class="tag">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
    @empty
        <p style="text-align: center; opacity: 0.7;">No entries yet. <a href="{{ route('diaries.create') }}">Create your first entry!</a></p>
    @endforelse
</div>

<div style="margin-top: 2rem; text-align: center;">
    <a href="{{ route('diaries.create') }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <span>✍️</span> Write New Entry
    </a>
</div>
@endsection