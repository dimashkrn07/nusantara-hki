<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->withCount('innovations')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', '%'.$search.'%')
                        ->orWhere('department', 'like', '%'.$search.'%')
                        ->orWhere('degree', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = UniqueSlug::for(StudyProgram::class, $data['name']);

        StudyProgram::query()->create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', [
            'program' => $studyProgram,
        ]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($studyProgram->name !== $data['name']) {
            $data['slug'] = UniqueSlug::for(StudyProgram::class, $data['name'], $studyProgram->id);
        }

        $studyProgram->update($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', Rule::in(array_keys(StudyProgram::DEGREE_OPTIONS))],
            'department' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
