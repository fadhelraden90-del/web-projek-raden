<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('settings.index', [
            'companyName' => Setting::get('company_name', config('app.name')),
            'companyAddress' => Setting::get('company_address'),
            'companyPhone' => Setting::get('company_phone'),
            'companyEmail' => Setting::get('company_email'),
            'companyWebsite' => Setting::get('company_website'),
            'receiptNote' => Setting::get('receipt_note'),
        ]);
    }

    public function updateCompany(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:120'],
            'company_address' => ['nullable', 'string', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:30'],
            'company_email' => ['nullable', 'email', 'max:120'],
            'company_website' => ['nullable', 'string', 'max:120'],
            'receipt_note' => ['nullable', 'string', 'max:255'],
        ], [], [
            'company_name' => 'nama perusahaan',
            'company_address' => 'alamat',
            'company_phone' => 'telepon',
            'company_email' => 'email',
            'company_website' => 'website',
            'receipt_note' => 'catatan bukti kunjungan',
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }

        return back()->with('success', 'Pengaturan perusahaan berhasil disimpan.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [], [
            'current_password' => 'password saat ini',
            'password' => 'password baru',
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
