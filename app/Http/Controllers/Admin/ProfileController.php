<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalProfile;
use App\Support\PortalDummyData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $profile = PortalProfile::query()->first();

        if (! $profile) {
            $profile = PortalProfile::query()->create(PortalDummyData::profile());
        }

        return view('admin.profile.edit', [
            'profile' => $profile,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'unit_name' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:100'],
            'hours' => ['required', 'string', 'max:255'],
            'leader_name' => ['required', 'string', 'max:255'],
            'leader_title' => ['required', 'string', 'max:255'],
            'welcome_short' => ['required', 'string'],
            'welcome_leader' => ['required', 'string'],
            'welcome_full' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'missions' => ['required', 'string'],
        ]);

        $profile = PortalProfile::query()->first();

        if (! $profile) {
            $profile = new PortalProfile();
        }

        $existing = $profile->exists ? $profile : null;

        $profile->fill([
            'unit_name' => $data['unit_name'],
            'institution' => $data['institution'],
            'address' => $data['address'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'hours' => $data['hours'],
            'leader_name' => $data['leader_name'],
            'leader_title' => $data['leader_title'],
            'welcome_short' => $data['welcome_short'],
            'welcome_leader' => $data['welcome_leader'],
            'welcome_full' => $this->toLines($data['welcome_full']),
            'vision' => $data['vision'],
            'missions' => $this->toLines($data['missions']),
            'duties' => $existing?->duties ?? PortalDummyData::profile()['duties'],
            'service_flow' => $existing?->service_flow ?? PortalDummyData::profile()['service_flow'],
        ]);

        $profile->save();

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil institusi berhasil diperbarui.');
    }

    /**
     * @return list<string>
     */
    private function toLines(string $value): array
    {
        $lines = preg_split('/\R+/', trim($value)) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line) => $line !== ''));
    }
}
