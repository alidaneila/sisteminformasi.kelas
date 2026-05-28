<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'user_nim',
        'title',
        'description',
        'deadline',
        'priority',
        'completed',
        'completed_at',
    ];

    protected $casts = [
        'completed'    => 'boolean',
        'deadline'     => 'date',
        'completed_at' => 'datetime',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_nim', 'nim');
    }

    // Scope: hanya task milik user yg sedang login
    public function scopeForUser($query, $nim)
    {
        return $query->where('user_nim', $nim);
    }

    // Scope: task yang belum selesai
    public function scopePending($query)
    {
        return $query->where('completed', false);
    }

    // Scope: task yang sudah selesai
    public function scopeCompleted($query)
    {
        return $query->where('completed', true);
    }

    // Accessor: cek apakah task sudah lewat deadline
    public function getIsOverdueAttribute()
    {
        return !$this->completed && $this->deadline->isPast();
    }

    // Accessor: badge warna berdasarkan priority
    public function getPriorityBadgeAttribute()
    {
        return match ($this->priority) {
            'high'   => 'danger',
            'medium' => 'warning',
            'low'    => 'success',
            default  => 'secondary',
        };
    }
}
