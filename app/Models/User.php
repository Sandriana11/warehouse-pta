<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('users')->logOnly([
            'name','first_name','last_name','username','email','role','department_id','division_id','job_title_id',
        ])->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    protected $fillable = [
        'first_name',
        'last_name',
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
        return $this->hasMany(
            Asset::class,
            'assigned_user_id'
        );
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'location_user')
            ->withPivot('is_primary')->withTimestamps();
    }

    public function primaryLocation(): BelongsToMany
    {
        return $this->locations()->wherePivot('is_primary', true);
    }

    public function accessibleLocationIds(): array
    {
        return $this->isUser() ? $this->locations()->pluck('locations.id')->map(fn ($id) => (int) $id)->all() : [];
    }

    public function hasGlobalLocationAccess(): bool
    {
        return in_array($this->role, ['super_admin', 'admin'], true);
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
        $jobTitle = strtolower(
            $this->jobTitle->name ?? ''
        );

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
