<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // 'role' is set from the admin Users screen only (there is no public sign-up).
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    public const ROLE_ADMIN = 'admin';

    /** Roles that can sign in to the admin panel. */
    public const ROLES = [
        'admin' => 'Administrator',
        'editor' => 'Editor',
        'support' => 'Support',
    ];

    /** What each role may manage. */
    public const PERMISSIONS = [
        'admin' => ['users', 'settings', 'content', 'blog', 'inbox'],
        'editor' => ['content', 'blog'],
        'support' => ['inbox'],
    ];

    public const ROLE_HELP = [
        'admin' => 'Full access: team members, email, WHMCS, tracking and everything below.',
        'editor' => 'Edits website content: pages, menus, blog posts, logo, header and footer. No settings or team access.',
        'support' => 'Reads and manages contact messages and newsletter subscribers only.',
    ];

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function canManage(string $area): bool
    {
        return in_array($area, self::PERMISSIONS[$this->role] ?? [], true);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return isset(self::PERMISSIONS[$this->role]);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
