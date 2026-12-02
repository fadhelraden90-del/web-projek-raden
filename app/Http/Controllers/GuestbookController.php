<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Guest;
use App\Models\Institution;
use App\Models\Setting;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GuestbookController extends Controller
{
    public function create(): View
    {
        return view('guestbook.create', [
            'employees' => Employee::active()->orderBy('name')->get(),
            'purposes' => Visit::PURPOSES,
            'companyName' => Setting::companyName(),
            'companyAddress' => Setting::get('company_address'),
            'companyPhone' => Setting::get('company_phone'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'institution' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'employee_id' => ['nullable', 'exists:employees,id'],
            'recipient_name' => ['required', 'string', 'min:2', 'max:100'],
            'purpose' => ['required', 'in:'.implode(',', Visit::PURPOSES)],
            'objective' => ['required', 'string', 'min:3', 'max:255'],
            'visitor_count' => ['required', 'integer', 'min:1', 'max:50'],
            'message' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'string', 'max:0'], // honeypot
        ], [], [
            'name' => 'nama lengkap',
            'institution' => 'asal instansi',
            'phone' => 'nomor telepon/WhatsApp',
            'employee_id' => 'pegawai yang ditemui',
            'recipient_name' => 'nama penerima',
            'purpose' => 'keperluan kunjungan',
            'objective' => 'tujuan kunjungan',
            'visitor_count' => 'jumlah orang',
        ]);

        unset($data['website']);

        $visit = DB::transaction(function () use ($data) {
            $institution = Institution::firstOrCreate(
                ['name' => trim($data['institution'])],
            );

            $guest = Guest::firstOrCreate(
                ['phone' => trim($data['phone'])],
                [
                    'name' => trim($data['name']),
                    'institution_id' => $institution->id,
                    'email' => $data['email'] ?? null,
                ],
            );

            if ($guest->institution_id !== $institution->id || ($data['email'] ?? null)) {
                $guest->fill([
                    'institution_id' => $institution->id,
                    'email' => $data['email'] ?? $guest->email,
                ])->save();
            }

            $now = Carbon::now();

            return Visit::create([
                'guest_id' => $guest->id,
                'employee_id' => $data['employee_id'] ?? null,
                'recipient_name' => trim($data['recipient_name']),
                'purpose' => $data['purpose'],
                'objective' => trim($data['objective']),
                'visitor_count' => $data['visitor_count'],
                'message' => $data['message'] ?? null,
                'visit_date' => $now->toDateString(),
                'check_in' => $now->format('H:i:s'),
                'status' => Visit::STATUS_BERKUNJUNG,
            ]);
        });

        return redirect()
            ->route('guestbook.receipt', $visit->receipt_token)
            ->with('success', 'Data kunjungan berhasil disimpan.');
    }

    public function receipt(Visit $visit): View
    {
        $visit->load(['guest.institution', 'employee']);

        return view('guestbook.receipt', [
            'visit' => $visit,
            'companyName' => Setting::companyName(),
            'companyAddress' => Setting::get('company_address', '-'),
            'companyPhone' => Setting::get('company_phone', '-'),
        ]);
    }
}
