<?php

namespace App\Models;

use App\Support\PortalDummyData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Innovation extends Model
{
    use HasFactory;

    public const IP_STATUSES = ['draft', 'diajukan', 'terdaftar', 'granted', 'ditolak'];

    public const IP_TYPES = ['hak_cipta', 'paten', 'paten_sederhana', 'merek', 'desain_industri'];

    protected $fillable = [
        'user_id',
        'study_program_id',
        'title',
        'slug',
        'inventors',
        'category',
        'ip_type',
        'registration_number',
        'ip_status',
        'year',
        'summary',
        'description',
        'image_path',
        'is_featured',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('ip_status', $status);
    }

    public function scopeIpType(Builder $query, string $type): Builder
    {
        return $query->where('ip_type', $type);
    }

    /**
     * Ringkasan jumlah inovasi publik per status HKI.
     *
     * @return array<string, int>
     */
    public static function publicStats(): array
    {
        $base = static::query()->where('is_published', true);

        $stats = ['total' => (clone $base)->count()];

        foreach (self::IP_STATUSES as $status) {
            $stats[$status] = (clone $base)->where('ip_status', $status)->count();
        }

        return $stats;
    }

    /**
     * Deskripsi bersektur (latar belakang, keunggulan, potensi industri).
     * Mendukung data JSON terstruktur dari seeder maupun teks paragraf biasa dari admin.
     *
     * @return array{background: string, advantages: string, industry_potential: string}
     */
    public function descriptionSections(): array
    {
        $raw = trim((string) $this->description);
        $decoded = json_decode($raw, true);

        if (is_array($decoded)) {
            return [
                'background' => (string) ($decoded['background'] ?? ''),
                'advantages' => (string) ($decoded['advantages'] ?? ''),
                'industry_potential' => (string) ($decoded['industry_potential'] ?? ''),
            ];
        }

        $paragraphs = array_values(array_filter(
            array_map('trim', preg_split('/\R+/', $raw) ?: []),
            fn (string $part) => $part !== ''
        ));

        return [
            'background' => $paragraphs[0] ?? $raw,
            'advantages' => $paragraphs[1] ?? '',
            'industry_potential' => $paragraphs[2] ?? '',
        ];
    }

    public function plainDescription(): string
    {
        return implode("\n\n", array_filter($this->descriptionSections(), fn (string $part) => $part !== ''));
    }

    /**
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'study_program_id' => $this->study_program_id,
            'study_program_name' => $this->studyProgram?->name ?? 'Lintas Program Studi',
            'title' => $this->title,
            'slug' => $this->slug,
            'inventors' => $this->inventors,
            'category' => $this->category,
            'ip_type' => $this->ip_type,
            'ip_type_label' => PortalDummyData::ipTypeLabel($this->ip_type),
            'registration_number' => $this->registration_number,
            'ip_status' => $this->ip_status,
            'year' => $this->year,
            'summary' => $this->summary,
            'description' => $this->descriptionSections(),
            'image_path' => $this->image_path,
            'is_featured' => (bool) $this->is_featured,
            'is_published' => (bool) $this->is_published,
        ];
    }
}
