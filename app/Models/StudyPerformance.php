<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyPerformance extends Model
{
    protected $table = 'study_performance';

    protected $fillable = [
        'user_nim', 'semester', 'ips', 'ipk', 'sks', 'catatan',
    ];

    protected $casts = [
        'ips' => 'decimal:2',
        'ipk' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_nim', 'nim');
    }

    public function scopeForUser($query, $nim)
    {
        return $query->where('user_nim', $nim)->orderBy('semester');
    }

    // Label predikat IPK
    public static function predikat(float $ipk): string
    {
        return match (true) {
            $ipk >= 3.51 => 'Dengan Pujian',
            $ipk >= 3.01 => 'Sangat Memuaskan',
            $ipk >= 2.76 => 'Memuaskan',
            $ipk >= 2.00 => 'Cukup',
            default      => 'Kurang',
        };
    }

    // Warna badge predikat
    public static function predikatColor(float $ipk): string
    {
        return match (true) {
            $ipk >= 3.51 => 'success',
            $ipk >= 3.01 => 'info',
            $ipk >= 2.76 => 'primary',
            $ipk >= 2.00 => 'warning',
            default      => 'danger',
        };
    }
}