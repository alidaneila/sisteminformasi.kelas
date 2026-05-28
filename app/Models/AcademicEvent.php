<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicEvent extends Model
{
    protected $table = 'academic_events';

    protected $fillable = [
        'user_nim', 'title', 'description',
        'start_date', 'end_date', 'start_time', 'end_time',
        'category', 'color', 'is_global',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_global'  => 'boolean',
    ];

    // Warna default per kategori
    public static function categoryColor(string $cat): string
    {
        return match ($cat) {
            'jadwal'      => '#3b82f6',
            'tugas'       => '#f59e0b',
            'pengumuman'  => '#ef4444',
            'event'       => '#8b5cf6',
            'libur'       => '#10b981',
            default       => '#6b7280',
        };
    }

    // Format untuk FullCalendar JSON
    public function toCalendarEvent(string $nim): array
    {
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'start'           => $this->start_date->format('Y-m-d') . ($this->start_time ? 'T' . $this->start_time : ''),
            'end'             => $this->end_date ? $this->end_date->format('Y-m-d') . ($this->end_time ? 'T' . $this->end_time : '') : null,
            'backgroundColor' => $this->color ?? self::categoryColor($this->category),
            'borderColor'     => $this->color ?? self::categoryColor($this->category),
            'extendedProps'   => [
                'description' => $this->description,
                'category'    => $this->category,
                'is_global'   => $this->is_global,
            ],
        ];
    }
}