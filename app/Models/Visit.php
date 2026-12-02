<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Visit extends Model
{
    use HasFactory;

    public const STATUS_BERKUNJUNG = 'berkunjung';

    public const STATUS_SELESAI = 'selesai';

    public const PURPOSES = [
        'Meeting / Koordinasi',
        'Interview',
        'Pengiriman Barang',
        'Maintenance / Perbaikan',
        'Kunjungan Dinas',
        'Studi Banding',
        'Lainnya',
    ];

    protected $fillable = [
        'guest_id',
        'employee_id',
        'recipient_name',
        'purpose',
        'objective',
        'visitor_count',
        'message',
        'visit_date',
        'check_in',
        'check_out',
        'status',
        'receipt_token',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'visitor_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $visit) {
            $visit->receipt_token ??= Str::random(48);
        });
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isStillVisiting(): bool
    {
        return $this->status === self::STATUS_BERKUNJUNG;
    }

    public function statusLabel(): string
    {
        return $this->isStillVisiting() ? 'Sedang Berkunjung' : 'Selesai';
    }

    public function checkInLabel(): string
    {
        return $this->check_in ? substr($this->check_in, 0, 5) : '-';
    }

    public function checkOutLabel(): string
    {
        return $this->check_out ? substr($this->check_out, 0, 5) : '-';
    }

    public function durationLabel(): string
    {
        if (! $this->check_out) {
            return '-';
        }

        $start = Carbon::parse($this->check_in);
        $end = Carbon::parse($this->check_out);

        if ($end->lessThan($start)) {
            $end->addDay();
        }

        $minutes = $start->diffInMinutes($end);

        return intdiv($minutes, 60).' jam '.($minutes % 60).' menit';
    }

    public function scopeStillVisiting(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_BERKUNJUNG);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->whereHas('guest', function (Builder $guest) use ($term) {
            $guest->where('name', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%");
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['date_from'] ?? null, fn (Builder $q, $date) => $q->whereDate('visit_date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn (Builder $q, $date) => $q->whereDate('visit_date', '<=', $date))
            ->when($filters['institution_id'] ?? null, fn (Builder $q, $id) => $q->whereHas('guest', fn (Builder $g) => $g->where('institution_id', $id)))
            ->when($filters['employee_id'] ?? null, fn (Builder $q, $id) => $q->where('employee_id', $id))
            ->when($filters['purpose'] ?? null, fn (Builder $q, $purpose) => $q->where('purpose', $purpose))
            ->when($filters['status'] ?? null, fn (Builder $q, $status) => $q->where('status', $status));
    }
}
