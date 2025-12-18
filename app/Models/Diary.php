<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diary extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'date',
        'mood',
        'tags',
        'is_private',
        'user_id'
    ];

    protected $casts = [
        'tags' => 'array',
        'date' => 'date',
        'is_private' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getMoodEmojiAttribute(): string
    {
        $moods = [
            'happy' => '😊',
            'sad' => '😢',
            'excited' => '😃',
            'angry' => '😠',
            'neutral' => '😐',
            'love' => '😍',
            'tired' => '😴',
        ];

        return $moods[$this->mood] ?? '📝';
    }
}