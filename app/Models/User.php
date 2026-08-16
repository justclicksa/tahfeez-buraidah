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

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'permissions',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * هل يملك المستخدم صلاحية إجراء معيّن على وحدة معيّنة؟
     * المدير يملك كل الصلاحيات دائماً.
     */
    public function hasPermission(string $resource, string $action): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $perms = $this->permissions ?? [];

        return in_array($action, $perms[$resource] ?? [], true);
    }

    /** هل يملك أي صلاحية على الوحدة (لعرضها في القائمة)؟ */
    public function canViewResource(string $resource): bool
    {
        return $this->hasPermission($resource, 'view');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'permissions' => 'array',
    ];
}
