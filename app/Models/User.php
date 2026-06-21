<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'nip',
        'name',
        'username',
        'email',
        'password',
        'role',

        'department_id',
        'division_id',
        'job_title_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function jobTitle()
    {
        return $this->belongsTo(JobTitle::class);
    }

    public function assignedAssets()
    {
        return $this->hasMany(Asset::class, 'assigned_user_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE HELPERS
    |--------------------------------------------------------------------------
    */

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isItSupport()
    {
        return $this->role === 'it_support';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    /*
    |--------------------------------------------------------------------------
    | TICKET PRIORITY HELPER
    |--------------------------------------------------------------------------
    */

    public function ticketPriorityByJobTitle()
    {
        $jobTitle = strtolower($this->jobTitle->name ?? '');

        if (
            str_contains($jobTitle, 'director') ||
            str_contains($jobTitle, 'direktur')
        ) {
            return 'vip';
        }

        if (
            str_contains($jobTitle, 'manager') ||
            str_contains($jobTitle, 'mgr') ||
            str_contains($jobTitle, 'spv') ||
            str_contains($jobTitle, 'supervisor') ||
            str_contains($jobTitle, 'deputy')
        ) {
            return 'high';
        }

        return 'medium';
    }

    public function ticketPriorityLabel()
    {
        return match ($this->ticketPriorityByJobTitle()) {
            'vip' => 'VIP',
            'high' => 'High',
            'medium' => 'Medium',
            default => 'Medium',
        };
    }
}