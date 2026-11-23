<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ViolationReport extends Model
{
    protected $guarded = [];

    protected $casts = [
        'incident_date' => 'date',
        'verified_at' => 'datetime',
        'handled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function violationType()
    {
        return $this->belongsTo(ViolationType::class);
    }

    public function violationSubtype()
    {
        return $this->belongsTo(ViolationSubtype::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function evidences()
    {
        return $this->hasMany(ReportEvidence::class);
    }

    // Status helpers
    public function getStatusLabelAttribute(): string
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user && $user->isKajur()) {
            if ($this->status === 'selesai' || $this->handled_at) {
                return 'Selesai';
            }
            return 'Belum Diperiksa';
        }

        if ($user && ($user->isKemahasiswaan() || $user->isAdmin())) {
            if (in_array($this->status, ['pending', 'dilaporkan'])) {
                return 'Belum Terverifikasi';
            }
            if ($this->status === 'ditolak') {
                return 'Ditolak';
            }
            return 'Selesai';
        }

        return match ($this->status) {
            'ditolak' => 'Ditolak',
            'pending', 'dilaporkan' => 'Belum Terverifikasi',
            default => 'Selesai',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user && $user->isKajur()) {
            if ($this->status === 'selesai' || $this->handled_at) {
                return 'report-status-verified';
            }
            return 'report-status-pending';
        }

        if ($user && ($user->isKemahasiswaan() || $user->isAdmin())) {
            if (in_array($this->status, ['pending', 'dilaporkan'])) {
                return 'report-status-pending';
            }
            if ($this->status === 'ditolak') {
                return 'report-status-rejected';
            }
            return 'report-status-verified';
        }

        return match ($this->status) {
            'ditolak' => 'report-status-rejected',
            'pending', 'dilaporkan' => 'report-status-pending',
            default => 'report-status-verified',
        };
    }

    public function getStatusIconAttribute(): string
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user && $user->isKajur()) {
            return ($this->status === 'selesai' || $this->handled_at) ? 'fa-check' : 'fa-clock';
        }

        if (in_array($this->status, ['pending', 'dilaporkan'])) {
            return 'fa-clock';
        }

        if ($this->status === 'ditolak') {
            return 'fa-times';
        }

        return 'fa-check';
    }

    // Display helpers
    public function getStudentNameAttribute(): string
    {
        return $this->reported_name ?: ($this->student?->name ?? 'Mahasiswa Belum Teridentifikasi');
    }

    public function getStudentNimAttribute(): string
    {
        return $this->reported_nim ?: ($this->student?->nim ?? '-');
    }

    public function getFacultyAttribute(): string
    {
        if (!empty($this->reported_faculty)) {
            return $this->reported_faculty;
        }
        $dept = $this->reported_department ?: $this->target_department;
        return \App\Http\Controllers\ReportController::departmentFacultyMap()[$dept] ?? 'Fakultas Lainnya';
    }

    public function getFacultyNameAttribute(): string
    {
        return $this->faculty;
    }

    public function getDepartmentNameAttribute(): string
    {
        return $this->target_department ?: ($this->reported_department ?: ($this->student?->study_program ?? '-'));
    }

    // Privacy / Anonymity helper
    public function getReporterDisplayNameAttribute(): string
    {
        $viewer = auth()->user();
        if ($viewer && in_array($viewer->role, ['kemahasiswaan', 'admin'])) {
            return $this->reporter ? $this->reporter->name : 'Anonim';
        }
        if ($viewer && $this->reporter_id === $viewer->id) {
            return $this->reporter->name . ' (Saya)';
        }
        return 'Pelapor Anonim (Dilindungi SIPMA)';
    }
}
