<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
    ];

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

    public function isAdmin()
    {
        try {
            $userRoles = $this->roles;
            // $userRoles = json_decode($userRoles);
            $userRoles = collect($userRoles);

            if ($userRoles->contains("1")) {
                return true;
            }
            return false;
        } catch (\Exception $e) {
            \Log::error($e);
            return false;
        }
    }

    public function getRoles()
    {
        $roles = collect();

        $userRoles = $this->roles; 
        // $userRoles = json_decode($userRoles); 
        $roles = collect($userRoles);

        return $roles;
    }
    
}
