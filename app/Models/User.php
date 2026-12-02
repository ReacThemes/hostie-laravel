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

    public const ROLE_DEMO = 'demo';

    /** Roles that can sign in to the admin panel. */
    public const ROLES = [
        'admin' => 'Administrator',
        'editor' => 'Editor',
        'support' => 'Support',
        'demo' => 'Demo (read-only)',
    ];

    /** What each role may manage. */
    public const PERMISSIONS = [
        'admin' => ['users', 'settings', 'content', 'blog', 'inbox'],
        'editor' => ['content', 'blog'],
        'support' => ['inbox'],
        // Sees the same screens as an editor plus settings and users, but cannot save (see App\Support\DemoMode).
        // No inbox: real visitors' messages stay private.
        'demo' => ['users', 'settings', 'content', 'blog'],
    ];

    public const ROLE_HELP = [
        'admin' => 'Full access: team members, email, WHMCS, tracking and everything below.',
        'editor' => 'Edits website content: pages, menus, blog posts, logo, header and footer. No settings or team access.',
        'support' => 'Reads and manages contact messages and newsletter subscribers only.',
        'demo' => 'For a public demo: can open the admin screens but nothing is saved. Never sees contact messages, email or tracking settings.',
    ];

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isDemo(): bool
    {
        return $this->role === self::ROLE_DEMO;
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
