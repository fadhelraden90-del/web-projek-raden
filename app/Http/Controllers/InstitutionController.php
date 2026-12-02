<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstitutionController extends Controller
{
    public function index(Request $request): View
    {
        $institutions = Institution::withCount('guests')
            ->when($request->search, fn ($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('institutions.index', compact('institutions'));
    }

    public function create(): View
    {
        return view('institutions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Institution::create($this->validated($request));

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Data instansi berhasil ditambahkan.');
    }

    public function edit(Institution $institution): View
    {
        return view('institutions.edit', compact('institution'));
    }

    public function update(Request $request, Institution $institution): RedirectResponse
    {
        $institution->update($this->validated($request, $institution));

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Data instansi berhasil diperbarui.');
    }

    public function destroy(Institution $institution): RedirectResponse
    {
        $institution->delete();

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Data instansi berhasil dihapus.');
    }

    private function validated(Request $request, ?Institution $institution = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('institutions', 'name')->ignore($institution?->id)],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
        ], [], [
            'name' => 'nama instansi',
            'address' => 'alamat',
            'phone' => 'telepon',
            'email' => 'email',
        ]);
    }
}
