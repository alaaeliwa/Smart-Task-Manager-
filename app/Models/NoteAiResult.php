<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteAiResult extends Model
{
    protected $fillable = [
        'note_id',
        'category',
        'summary',
        'keywords',
        'actions',
        'language',
        'raw_response'
    ];

    protected $casts = [
        'keywords' => 'array',
        'actions' => 'array',
        'raw_response' => 'array'
    ];

    public function note()
    {
        return $this->belongsTo(Note::class);
    }
}