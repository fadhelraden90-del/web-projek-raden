<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Guest;
use App\Models\Institution;
use App\Models\Setting;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@radenbukutamu.test'],
            [
                'name' => 'Administrator',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'phone' => '081234567890',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'petugas@radenbukutamu.test'],
            [
                'name' => 'Petugas Front Office',
                'password' => 'password',
                'role' => User::ROLE_PETUGAS,
                'phone' => '081234567891',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $settings = [
            'company_name' => 'PT Raden Nusantara',
            'company_address' => 'Jl. Jenderal Sudirman No. 88, Bandung, Jawa Barat',
            'company_phone' => '(022) 1234-5678',
            'company_email' => 'info@radennusantara.co.id',
            'company_website' => 'www.radennusantara.co.id',
            'receipt_note' => 'Terima kasih atas kunjungan Anda. Simpan bukti ini selama berada di area perusahaan.',
        ];

        foreach ($settings as $key => $value) {
            Setting::put($key, $value);
        }

        $institutions = collect([
            ['name' => 'PT Maju Bersama', 'address' => 'Jl. Asia Afrika No. 12, Bandung', 'phone' => '022-4201234', 'email' => 'halo@majubersama.co.id'],
            ['name' => 'CV Teknologi Cerdas', 'address' => 'Jl. Dipati Ukur No. 45, Bandung', 'phone' => '022-2509876', 'email' => 'info@teknologicerdas.id'],
            ['name' => 'SMK Negeri 1 Bandung', 'address' => 'Jl. Wastukancana No. 3, Bandung', 'phone' => '022-4234567', 'email' => 'humas@smkn1bandung.sch.id'],
            ['name' => 'Bank Nusantara Cabang Bandung', 'area' => null, 'address' => 'Jl. Merdeka No. 20, Bandung', 'phone' => '022-4211111', 'email' => 'bandung@banknusantara.co.id'],
            ['name' => 'Dinas Pendidikan Jawa Barat', 'address' => 'Jl. Dr. Radjiman No. 6, Bandung', 'phone' => '022-4260000', 'email' => 'disdik@jabarprov.go.id'],
        ])->mapWithKeys(function (array $institution) {
            unset($institution['area']);

            $model = Institution::updateOrCreate(['name' => $institution['name']], $institution);

            return [$model->name => $model];
        });

        $employees = collect([
            ['name' => 'Budi Santoso', 'position' => 'Direktur Utama', 'department' => 'Direksi', 'phone' => '081211110001', 'email' => 'budi@radennusantara.co.id'],
            ['name' => 'Siti Aminah', 'position' => 'Manajer HRD', 'department' => 'HRD', 'phone' => '081211110002', 'email' => 'siti@radennusantara.co.id'],
            ['name' => 'Andi Wijaya', 'position' => 'Manajer Keuangan', 'department' => 'Keuangan', 'phone' => '081211110003', 'email' => 'andi@radennusantara.co.id'],
            ['name' => 'Dewi Lestari', 'position' => 'Koordinator Umum', 'department' => 'Umum', 'phone' => '081211110004', 'email' => 'dewi@radennusantara.co.id'],
            ['name' => 'Rizky Pratama', 'position' => 'Staf IT', 'department' => 'Teknologi Informasi', 'phone' => '081211110005', 'email' => 'rizky@radennusantara.co.id'],
        ])->mapWithKeys(function (array $employee) {
            $model = Employee::updateOrCreate(['name' => $employee['name']], $employee);

            return [$model->name => $model];
        });

        $purposes = [
            'Meeting / Koordinasi',
            'Interview',
            'Pengiriman Barang',
            'Maintenance / Perbaikan',
            'Kunjungan Dinas',
            'Studi Banding',
        ];

        $guests = [
            ['name' => 'Ahmad Fauzi', 'institution' => 'PT Maju Bersama', 'phone' => '081399990001', 'email' => 'ahmad@majubersama.co.id', 'employee' => 'Budi Santoso', 'purpose' => 'Meeting / Koordinasi', 'objective' => 'Pembahasan kerja sama distribusi regional', 'count' => 3, 'days' => 0, 'in' => '09:15', 'out' => null],
            ['name' => 'Rina Kartika', 'institution' => 'CV Teknologi Cerdas', 'phone' => '081399990002', 'email' => 'rina@teknologicerdas.id', 'employee' => 'Rizky Pratama', 'purpose' => 'Maintenance / Perbaikan', 'objective' => 'Perawatan server dan jaringan kantor', 'count' => 2, 'days' => 0, 'in' => '10:30', 'out' => null],
            ['name' => 'Hendra Gunawan', 'institution' => 'Bank Nusantara Cabang Bandung', 'phone' => '081399990003', 'email' => 'hendra@banknusantara.co.id', 'employee' => 'Andi Wijaya', 'purpose' => 'Meeting / Koordinasi', 'objective' => 'Verifikasi dokumen pembiayaan perusahaan', 'count' => 1, 'days' => 0, 'in' => '13:00', 'out' => '14:10'],
            ['name' => 'Maya Puspita', 'institution' => 'SMK Negeri 1 Bandung', 'phone' => '081399990004', 'email' => 'maya@smkn1bandung.sch.id', 'employee' => 'Siti Aminah', 'purpose' => 'Studi Banding', 'objective' => 'Kunjungan PKL siswa jurusan administrasi', 'count' => 25, 'days' => 2, 'in' => '08:45', 'out' => '11:30'],
            ['name' => 'Deden Supriadi', 'institution' => 'Dinas Pendidikan Jawa Barat', 'phone' => '081399990005', 'email' => 'deden@jabarprov.go.id', 'employee' => 'Dewi Lestari', 'purpose' => 'Kunjungan Dinas', 'objective' => 'Koordinasi program magang bersertifikat', 'count' => 4, 'days' => 4, 'in' => '09:00', 'out' => '10:15'],
            ['name' => 'Lina Marlina', 'institution' => 'PT Maju Bersama', 'phone' => '081399990006', 'email' => 'lina@majubersama.co.id', 'employee' => 'Siti Aminah', 'purpose' => 'Interview', 'objective' => 'Wawancara kandidat staf administrasi', 'count' => 1, 'days' => 6, 'in' => '14:00', 'out' => '15:00'],
            ['name' => 'Yoga Saputra', 'institution' => 'CV Teknologi Cerdas', 'phone' => '081399990007', 'email' => 'yoga@teknologicerdas.id', 'employee' => 'Rizky Pratama', 'purpose' => 'Pengiriman Barang', 'objective' => 'Pengiriman perangkat komputer kantor', 'count' => 2, 'days' => 9, 'in' => '11:20', 'out' => '11:45'],
            ['name' => 'Nadia Rahmawati', 'institution' => 'Bank Nusantara Cabang Bandung', 'phone' => '081399990008', 'email' => 'nadia@banknusantara.co.id', 'employee' => 'Andi Wijaya', 'purpose' => 'Meeting / Koordinasi', 'objective' => 'Sosialisasi produk payroll perusahaan', 'count' => 2, 'days' => 15, 'in' => '10:00', 'out' => '11:15'],
        ];

        foreach ($guests as $item) {
            $institution = $institutions[$item['institution']];
            $employee = $employees[$item['employee']];
            $date = Carbon::today()->subDays($item['days']);

            $guest = Guest::updateOrCreate(
                ['phone' => $item['phone']],
                [
                    'name' => $item['name'],
                    'institution_id' => $institution->id,
                    'email' => $item['email'],
                ],
            );

            Visit::updateOrCreate(
                [
                    'guest_id' => $guest->id,
                    'visit_date' => $date->toDateString(),
                    'check_in' => $item['in'].':00',
                ],
                [
                    'employee_id' => $employee->id,
                    'recipient_name' => $employee->name,
                    'purpose' => $item['purpose'],
                    'objective' => $item['objective'],
                    'visitor_count' => $item['count'],
                    'message' => null,
                    'check_out' => $item['out'] ? $item['out'].':00' : null,
                    'status' => $item['out'] ? Visit::STATUS_SELESAI : Visit::STATUS_BERKUNJUNG,
                    'receipt_token' => Str::random(48),
                ],
            );
        }
    }
}
