<?php

namespace App\Models;

use App\Support\PortalDummyData;
use Illuminate\Database\Eloquent\Model;

class PortalProfile extends Model
{
    protected $fillable = [
        'unit_name',
        'institution',
        'address',
        'email',
        'phone',
        'hours',
        'leader_name',
        'leader_title',
        'welcome_short',
        'welcome_leader',
        'welcome_full',
        'vision',
        'missions',
        'duties',
        'service_flow',
    ];

    protected function casts(): array
    {
        return [
            'welcome_full' => 'array',
            'missions' => 'array',
            'duties' => 'array',
            'service_flow' => 'array',
        ];
    }

    /**
     * Profil institusi dalam bentuk array yang dipakai halaman publik.
     *
     * @return array<string, mixed>
     */
    public static function currentArray(): array
    {
        $profile = static::query()->first();

        if (! $profile) {
            return PortalDummyData::profile();
        }

        return [
            'id' => $profile->id,
            'unit_name' => $profile->unit_name,
            'institution' => $profile->institution,
            'address' => $profile->address,
            'email' => $profile->email,
            'phone' => $profile->phone,
            'hours' => $profile->hours,
            'leader_name' => $profile->leader_name,
            'leader_title' => $profile->leader_title,
            'welcome_short' => $profile->welcome_short,
            'welcome_leader' => $profile->welcome_leader,
            'welcome_full' => $profile->welcome_full ?? [],
            'vision' => $profile->vision,
            'missions' => $profile->missions ?? [],
            'duties' => $profile->duties ?? [],
            'service_flow' => $profile->service_flow ?? [],
        ];
    }
}
