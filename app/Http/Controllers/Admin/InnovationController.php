<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Innovation;
use App\Models\StudyProgram;
use App\Support\PortalDummyData;
use App\Support\UniqueSlug;
use App\Support\UploadStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InnovationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $ipType = trim((string) $request->query('jenis', ''));
        $year = trim((string) $request->query('tahun', ''));

        $innovations = Innovation::query()
            ->with(['studyProgram', 'user'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', '%'.$search.'%')
                        ->orWhere('inventors', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, Innovation::IP_STATUSES, true), fn ($query) => $query->where('ip_status', $status))
            ->when(in_array($ipType, Innovation::IP_TYPES, true), fn ($query) => $query->where('ip_type', $ipType))
            ->when($year !== '' && is_numeric($year), fn ($query) => $query->where('year', (int) $year))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $years = Innovation::query()
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->all();

        return view('admin.innovations.index', [
            'innovations' => $innovations,
            'search' => $search,
            'status' => $status,
            'ipType' => $ipType,
            'year' => $year,
            'statusOptions' => PortalDummyData::ipStatusOptions(),
            'ipTypeOptions' => PortalDummyData::ipTypeOptions(),
            'yearOptions' => $years,
        ]);
    }

    public function create(): View
    {
        return view('admin.innovations.create', [
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'statusOptions' => PortalDummyData::ipStatusOptions(),
            'ipTypeOptions' => PortalDummyData::ipTypeOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['user_id'] = $request->user()->id;
        $data['slug'] = UniqueSlug::for(Innovation::class, $data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image_path'] = UploadStorage::store($request->file('image'), 'innovations');
        }

        Innovation::query()->create($data);

        return redirect()
            ->route('admin.innovations.index')
            ->with('success', 'Data inovasi berhasil ditambahkan.');
    }

    public function edit(Innovation $innovation): View
    {
        return view('admin.innovations.edit', [
            'innovation' => $innovation,
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'statusOptions' => PortalDummyData::ipStatusOptions(),
            'ipTypeOptions' => PortalDummyData::ipTypeOptions(),
        ]);
    }

    public function update(Request $request, Innovation $innovation): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($innovation->title !== $data['title']) {
            $data['slug'] = UniqueSlug::for(Innovation::class, $data['title'], $innovation->id);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            UploadStorage::delete($innovation->image_path);
            $data['image_path'] = UploadStorage::store($request->file('image'), 'innovations');
        } elseif ($request->boolean('remove_image')) {
            UploadStorage::delete($innovation->image_path);
            $data['image_path'] = null;
        }

        $innovation->update($data);

        return redirect()
            ->route('admin.innovations.index')
            ->with('success', 'Data inovasi berhasil diperbarui.');
    }

    public function destroy(Innovation $innovation): RedirectResponse
    {
        UploadStorage::delete($innovation->image_path);
        $innovation->delete();

        return redirect()
            ->route('admin.innovations.index')
            ->with('success', 'Data inovasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'study_program_id' => ['nullable', 'integer', Rule::exists('study_programs', 'id')],
            'inventors' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'ip_type' => ['required', Rule::in(Innovation::IP_TYPES)],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'ip_status' => ['required', Rule::in(Innovation::IP_STATUSES)],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'summary' => ['required', 'string', 'max:2000'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        unset($data['image'], $data['remove_image'], $data['is_featured'], $data['is_published']);

        return $data;
    }
}
