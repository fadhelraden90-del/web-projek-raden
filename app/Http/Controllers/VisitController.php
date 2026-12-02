<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Guest;
use App\Models\Institution;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only([
            'search', 'date_from', 'date_to', 'institution_id',
            'employee_id', 'purpose', 'status',
        ]);

        $visits = Visit::with(['guest.institution', 'employee'])
            ->search($filters['search'] ?? null)
            ->filter($filters)
            ->latest('visit_date')
            ->latest('check_in')
            ->paginate(12)
            ->withQueryString();

        return view('visits.index', [
            'visits' => $visits,
            'filters' => $filters,
            'institutions' => Institution::orderBy('name')->get(),
            'employees' => Employee::orderBy('name')->get(),
            'purposes' => Visit::PURPOSES,
            'totalVisitors' => (clone $visits)->sum('visitor_count'),
        ]);
    }

    public function create(): View
    {
        return view('visits.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $visit = DB::transaction(function () use ($data) {
            $guest = $this->saveGuest($data);

            return Visit::create([
                ...$this->visitPayload($data),
                'guest_id' => $guest->id,
                'receipt_token' => null,
                'created_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('admin.visits.show', $visit)
            ->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    public function show(Visit $visit): View
    {
        $visit->load(['guest.institution', 'employee', 'creator']);

        return view('visits.show', compact('visit'));
    }

    public function edit(Visit $visit): View
    {
        $visit->load('guest');

        return view('visits.edit', [
            ...$this->formData(),
            'visit' => $visit,
        ]);
    }

    public function update(Request $request, Visit $visit): RedirectResponse
    {
        $data = $this->validated($request, $visit);

        DB::transaction(function () use ($visit, $data) {
            $guest = $this->saveGuest($data);
            $visit->update([
                ...$this->visitPayload($data),
                'guest_id' => $guest->id,
            ]);
        });

        return redirect()
            ->route('admin.visits.show', $visit)
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Visit $visit): RedirectResponse
    {
        $visit->delete();

        return redirect()
            ->route('admin.visits.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }

    public function checkout(Request $request, Visit $visit): RedirectResponse
    {
        if (! $visit->isStillVisiting()) {
            return back()->with('error', 'Kunjungan ini sudah dicatat pulang.');
        }

        $data = $request->validate([
            'check_out' => ['required', 'date_format:H:i'],
        ], [], ['check_out' => 'jam kepulangan']);

        if ($data['check_out'] < substr($visit->check_in, 0, 5)) {
            return back()
                ->withErrors(['check_out' => 'Jam kepulangan tidak boleh lebih awal dari jam kedatangan.'])
                ->withInput();
        }

        $visit->update([
            'check_out' => $data['check_out'].':00',
            'status' => Visit::STATUS_SELESAI,
        ]);

        return back()->with('success', 'Jam kepulangan tamu berhasil dicatat.');
    }

    private function formData(): array
    {
        return [
            'institutions' => Institution::orderBy('name')->get(),
            'employees' => Employee::active()->orderBy('name')->get(),
            'purposes' => Visit::PURPOSES,
        ];
    }

    private function validated(Request $request, ?Visit $visit = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'institution_id' => ['required', 'exists:institutions,id'],
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'employee_id' => ['nullable', 'exists:employees,id'],
            'recipient_name' => ['required', 'string', 'min:2', 'max:100'],
            'purpose' => ['required', 'in:'.implode(',', Visit::PURPOSES)],
            'objective' => ['required', 'string', 'min:3', 'max:255'],
            'visitor_count' => ['required', 'integer', 'min:1', 'max:50'],
            'message' => ['nullable', 'string', 'max:500'],
            'visit_date' => ['required', 'date'],
            'check_in' => ['required', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'status' => ['required', Rule::in([Visit::STATUS_BERKUNJUNG, Visit::STATUS_SELESAI])],
        ], [], [
            'name' => 'nama tamu',
            'institution_id' => 'instansi',
            'phone' => 'nomor telepon',
            'purpose' => 'keperluan kunjungan',
            'objective' => 'tujuan kunjungan',
            'visitor_count' => 'jumlah orang',
            'visit_date' => 'tanggal kunjungan',
            'check_in' => 'jam kedatangan',
            'check_out' => 'jam kepulangan',
        ]);
    }

    private function saveGuest(array $data): Guest
    {
        $guest = Guest::firstOrNew(['phone' => trim($data['phone'])]);
        $guest->fill([
            'name' => trim($data['name']),
            'institution_id' => $data['institution_id'],
            'email' => $data['email'] ?? null,
        ])->save();

        return $guest;
    }

    private function visitPayload(array $data): array
    {
        return [
            'employee_id' => $data['employee_id'] ?? null,
            'recipient_name' => trim($data['recipient_name']),
            'purpose' => $data['purpose'],
            'objective' => trim($data['objective']),
            'visitor_count' => $data['visitor_count'],
            'message' => $data['message'] ?? null,
            'visit_date' => $data['visit_date'],
            'check_in' => $data['check_in'].':00',
            'check_out' => filled($data['check_out'] ?? null) ? $data['check_out'].':00' : null,
            'status' => $data['status'],
        ];
    }
}
