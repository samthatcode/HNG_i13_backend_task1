<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StringAnalyzer extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'value',
        'length',
        'is_palindrome',
        'unique_characters',
        'word_count',
        'sha256_hash',
        'character_frequency_map',
    ];

    protected $casts = [
        'is_palindrome' => 'boolean',
        'character_frequency_map' => 'array',
        'created_at' => 'datetime',
    ];
}
