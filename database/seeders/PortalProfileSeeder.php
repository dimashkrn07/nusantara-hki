<?php

namespace Database\Seeders;

use App\Models\PortalProfile;
use App\Support\PortalDummyData;
use Illuminate\Database\Seeder;

class PortalProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profile = PortalDummyData::profile();

        PortalProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'unit_name' => $profile['unit_name'],
                'institution' => $profile['institution'],
                'address' => $profile['address'],
                'email' => $profile['email'],
                'phone' => $profile['phone'],
                'hours' => $profile['hours'],
                'leader_name' => $profile['leader_name'],
                'leader_title' => $profile['leader_title'],
                'welcome_short' => $profile['welcome_short'],
                'welcome_leader' => $profile['welcome_leader'],
                'welcome_full' => $profile['welcome_full'],
                'vision' => $profile['vision'],
                'missions' => $profile['missions'],
                'duties' => $profile['duties'],
                'service_flow' => $profile['service_flow'],
            ]
        );
    }
}
