{{-- edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Entry')

@section('content')
<div style="max-width: 48rem; margin: 0 auto;">
    <h1 style="font-size: 2rem; margin-bottom: 2rem;">✏️ Edit Diary Entry</h1>
    
    <form method="POST" action="{{ route('diaries.update', $diary) }}">
        @csrf
        @method('PUT')
        
        <div class="card" style="margin-bottom: 1rem;">
            <label for="title" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Title</label>
            <input type="text" 
                   id="title" 
                   name="title" 
                   value="{{ old('title', $diary->title) }}"
                   required
                   style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--card-bg); color: var(--text-color);">
        </div>
        
        <div class="card" style="margin-bottom: 1rem;">
            <label for="date" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Date</label>
            <input type="date" 
                   id="date" 
                   name="date" 
                   value="{{ old('date', $diary->date->format('Y-m-d')) }}"
                   required
                   style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--card-bg); color: var(--text-color);">
        </div>
        
        <div class="card" style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">How are you feeling?</label>
            <input type="hidden" id="mood" name="mood" value="{{ old('mood', $diary->mood) }}">
            <div class="emoji-picker">
                <div class="emoji-option {{ old('mood', $diary->mood) == 'happy' ? 'selected' : '' }}" onclick="selectEmoji('happy', 'mood')">😊 Happy</div>
                <div class="emoji-option {{ old('mood', $diary->mood) == 'sad' ? 'selected' : '' }}" onclick="selectEmoji('sad', 'mood')">😢 Sad</div>
                <div class="emoji-option {{ old('mood', $diary->mood) == 'excited' ? 'selected' : '' }}" onclick="selectEmoji('excited', 'mood')">😃 Excited</div>
                <div class="emoji-option {{ old('mood', $diary->mood) == 'angry' ? 'selected' : '' }}" onclick="selectEmoji('angry', 'mood')">😠 Angry</div>
                <div class="emoji-option {{ old('mood', $diary->mood) == 'neutral' ? 'selected' : '' }}" onclick="selectEmoji('neutral', 'mood')">😐 Neutral</div>
                <div class="emoji-option {{ old('mood', $diary->mood) == 'love' ? 'selected' : '' }}" onclick="selectEmoji('love', 'mood')">😍 In Love</div>
                <div class="emoji-option {{ old('mood', $diary->mood) == 'tired' ? 'selected' : '' }}" onclick="selectEmoji('tired', 'mood')">😴 Tired</div>
            </div>
        </div>
        
        <div class="card" style="margin-bottom: 1rem;">
            <label for="content" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Content</label>
            <textarea id="content" 
                      name="content" 
                      rows="10"
                      required
                      style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--card-bg); color: var(--text-color); font-family: 'Crimson Pro', serif;">{{ old('content', $diary->content) }}</textarea>
        </div>
        
        <div class="card" style="margin-bottom: 1rem;">
            <label for="tags" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                Tags (comma-separated)
            </label>
            <input type="text" 
                   id="tags" 
                   name="tags" 
                   value="{{ old('tags', implode(', ', $diary->tags ?? [])) }}"
                   placeholder="e.g., travel, family, work, dreams"
                   style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem; background-color: var(--card-bg); color: var(--text-color);">
        </div>
        
        <div class="card" style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox" 
                       name="is_private" 
                       value="1"
                       {{ old('is_private', $diary->is_private) ? 'checked' : '' }}
                       style="width: 1.25rem; height: 1.25rem;">
                <span>🔒 Make this entry private (only visible to you)</span>
            </label>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn-primary" style="padding: 0.75rem 2rem;">Update Entry</button>
            <a href="{{ route('diaries.show', $diary) }}" class="nav-link" style="padding: 0.75rem 2rem;">Cancel</a>
        </div>
    </form>
</div>
@endsection