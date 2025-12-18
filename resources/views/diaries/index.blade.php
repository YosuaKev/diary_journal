@extends('layouts.app')

@section('title', 'My Diaries')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="font-size: 2rem;">My Diary Entries</h1>
    <a href="{{ route('diaries.create') }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <span>✍️</span> New Entry
    </a>
</div>

<div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
    <input type="text" 
           placeholder="Search entries..." 
           style="flex: 1; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--card-bg); color: var(--text-color);">
    <select style="padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--card-bg); color: var(--text-color);">
        <option>All Moods</option>
        <option>Happy</option>
        <option>Sad</option>
        <option>Excited</option>
        <option>Angry</option>
    </select>
</div>

@forelse($diaries as $diary)
    <div class="card" style="cursor: pointer;" onclick="window.location='{{ route('diaries.show', $diary) }}'">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
            <h3 style="margin: 0; font-size: 1.25rem;">{{ $diary->title }}</h3>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                @if($diary->is_private)
                    <span style="color: #ED64A6;">🔒</span>
                @endif
                <span class="mood-badge">{{ $diary->mood_emoji }} {{ $diary->mood }}</span>
                <span style="opacity: 0.7; font-size: 0.875rem;">
                    {{ \Carbon\Carbon::parse($diary->date)->format('M d, Y') }}
                </span>
            </div>
        </div>
        
        <p style="margin-bottom: 1rem; opacity: 0.9;">
            {{ Str::limit(strip_tags($diary->content), 200) }}
        </p>
        
        @if($diary->tags)
            <div style="margin-top: 1rem;">
                @foreach($diary->tags as $tag)
                    <span class="tag">{{ $tag }}</span>
                @endforeach
            </div>
        @endif
        
        <div style="display: flex; gap: 1rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
            <a href="{{ route('diaries.edit', $diary) }}" 
               class="nav-link" 
               style="padding: 0.25rem 0.75rem; font-size: 0.875rem;"
               onclick="event.stopPropagation()">
                ✏️ Edit
            </a>
            <form method="POST" 
                  action="{{ route('diaries.destroy', $diary) }}" 
                  style="margin: 0;"
                  onclick="event.stopPropagation()"
                  onsubmit="return confirm('Are you sure you want to delete this entry?')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="nav-link" 
                        style="padding: 0.25rem 0.75rem; font-size: 0.875rem; background: none; border: none; cursor: pointer; color: #F56565;">
                    🗑️ Delete
                </button>
            </form>
        </div>
    </div>
@empty
    <div class="card" style="text-align: center; padding: 3rem;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">📝</div>
        <h3 style="margin-bottom: 1rem;">No entries yet</h3>
        <p style="opacity: 0.8; margin-bottom: 1.5rem;">Start your diary journey by writing your first entry!</p>
        <a href="{{ route('diaries.create') }}" class="btn-primary">Create Your First Entry</a>
    </div>
@endforelse

<div style="margin-top: 2rem;">
    {{ $diaries->links() }}
</div>
@endsection