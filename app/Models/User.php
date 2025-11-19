<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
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
    ];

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
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
        public function tickets()
    {
        // tickets created by the user
        return $this->hasMany(Ticket::class, 'user_id');
    }

    public function assignedTickets()
    {
        // tickets assigned to this user (as admin/staff)
        return $this->hasMany(Ticket::class, 'assigned_to');
    }

    public function ticketNotes()
    {
        return $this->hasMany(TicketNote::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
