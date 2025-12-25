<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Casts\Attribute;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'job_title',
        'bio',
        'avatar',
        'resume',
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

    // 2. TAMBAHKAN PROPERTI INI DI DALAM CLASS
    // Fungsinya: Agar 'avatar_url' otomatis muncul saat return JSON
    protected $appends = ['avatar_url'];

    // 3. TAMBAHKAN FUNGSI INI DI DALAM CLASS (Paling bawah sebelum tutup kurung kurawal)
    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                // Jika di database ada isinya (misal: "avatars/foto1.jpg")
                if ($this->avatar) {
                    // Ubah jadi link lengkap: "http://localhost:8000/storage/avatars/foto1.jpg"
                    return url('storage/' . $this->avatar);
                }
                
                return null; 
            },
        );
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }
}
