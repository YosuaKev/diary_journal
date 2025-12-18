@extends('layouts.app')

@section('title', $diary->title)

@section('content')
<div style="max-width: 48rem; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">{{ $diary->title }}</h1>
            <div style="display: flex; align-items: center; gap: 1rem; opacity: 0.8;">
                <span>{{ \Carbon\Carbon::parse($diary->date)->format('F d, Y') }}</span>
                <span>•</span>
                <span class="mood-badge">{{ $diary->mood_emoji }} {{ $diary->mood }}</span>
                @if($diary->is_private)
                    <span style="color: #ED64A6;">🔒 Private</span>
                @endif
            </div>
        </div>
        
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('diaries.edit', $diary) }}" class="nav-link">✏️ Edit</a>
            <form method="POST" action="{{ route('diaries.destroy', $diary) }}" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="nav-link" style="color: #F56565;">🗑️ Delete</button>
            </form>
        </div>
    </div>
    
    @if($diary->tags)
        <div style="margin-bottom: 2rem;">
            @foreach($diary->tags as $tag)
                <span class="tag">{{ $tag }}</span>
            @endforeach
        </div>
    @endif
    
    <div class="card">
        <div class="diary-content">
            {!! nl2br(e($diary->content)) !!}
        </div>
    </div>
    
    <div style="margin-top: 2rem; display: flex; justify-content: space-between;">
        <a href="{{ route('diaries.index') }}" class="nav-link" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            ← Back to All Entries
        </a>
        <div style="display: flex; gap: 1rem;">
            @if($diary->created_at->diffInDays() > 0)
                <span style="opacity: 0.7; font-size: 0.875rem;">
                    Created {{ $diary->created_at->diffForHumans() }}
                </span>
            @endif
            @if($diary->updated_at != $diary->created_at)
                <span style="opacity: 0.7; font-size: 0.875rem;">
                    Updated {{ $diary->updated_at->diffForHumans() }}
                </span>
            @endif
        </div>
    </div>
</div>
@endsection