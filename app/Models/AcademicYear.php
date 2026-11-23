<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    protected $fillable = [
        'year',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Tentukan Tahun Akademik aktif otomatis berdasarkan tanggal / bulan berjalan:
     * - Agustus - Desember (Bulan 8 - 12): Gasal (contoh: 2026/2027 Gasal)
     * - Januari - Juli (Bulan 1 - 7): Genap (contoh: 2026/2027 Genap)
     */
    public static function getAutomaticActiveYear(?\DateTimeInterface $date = null): string
    {
        $target = $date ?: now();
        $month = (int) $target->format('n');
        $year = (int) $target->format('Y');

        if ($month >= 8) {
            // Agustus s.d. Desember
            return $year . '/' . ($year + 1) . ' Gasal';
        } else {
            // Januari s.d. Juli
            return ($year - 1) . '/' . $year . ' Genap';
        }
    }

    /**
     * Get currently active academic year name.
     * Otomatis sinkronisasi dengan aturan kalender akademik bulan berjalan.
     */
    public static function getActiveYear(): string
    {
        $autoYear = static::getAutomaticActiveYear();

        try {
            $currentActive = static::where('is_active', true)->first();
            if (!$currentActive || $currentActive->year !== $autoYear) {
                static::query()->update(['is_active' => false]);
                $record = static::firstOrCreate(
                    ['year' => $autoYear],
                    ['is_active' => true]
                );
                if (!$record->is_active) {
                    $record->is_active = true;
                    $record->save();
                }
            }
        } catch (\Throwable $e) {
            // Fallback gracefully jika database belum siap / mode test
        }

        return $autoYear;
    }

    public function getYearOnlyAttribute(): string
    {
        return preg_replace('/\\s+(Gasal|Genap)$/u', '', $this->year) ?: $this->year;
    }

    public function getSemesterNameAttribute(): string
    {
        return preg_match('/\\b(Genap)$/u', $this->year) ? 'Genap' : 'Gasal';
    }

    /**
     * Set a specific academic year as active and deactivate all others.
     */
    public static function setActive(string $year): static
    {
        static::query()->update(['is_active' => false]);

        $record = static::firstOrCreate(
            ['year' => trim($year)],
            ['is_active' => true]
        );

        $record->is_active = true;
        $record->save();

        return $record;
    }
}
