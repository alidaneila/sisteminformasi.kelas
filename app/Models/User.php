<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    // Paksa Laravel pakai 'nim' sebagai kolom login
    public function getAuthIdentifierName()
    {
        return 'nim';
    }

    public function getAuthIdentifier()
    {
        return $this->nim;
    }

    public function getAuthPassword()
    {
        return $this->password;
    }

    protected $fillable = [
        'nim',
        'name',
        'email',
        'phone',
        'bio',
        'profile_picture',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi ke Tasks
    public function tasks()
    {
        return $this->hasMany(\App\Models\Task::class, 'user_nim', 'nim');
    }

    // Statistik task
    public function taskStats()
    {
        $tasks = $this->tasks;
        return [
            'total'     => $tasks->count(),
            'completed' => $tasks->where('completed', true)->count(),
            'pending'   => $tasks->where('completed', false)->count(),
            'overdue'   => $tasks->where('completed', false)
                                 ->filter(fn($t) => $t->deadline->isPast())->count(),
        ];
    }
}
