<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasFactory;

    public const DEGREE_OPTIONS = [
        'D3' => 'D3',
        'D4' => 'D4',
        'S2 Terapan' => 'S2 Terapan',
    ];

    protected $fillable = [
        'name',
        'slug',
        'degree',
        'department',
        'description',
    ];

    public function innovations(): HasMany
    {
        return $this->hasMany(Innovation::class);
    }

    public function publishedInnovations(): HasMany
    {
        return $this->innovations()->where('is_published', true);
    }
}
