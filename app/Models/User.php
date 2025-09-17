<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Enums\Role;

class User extends Authenticatable
{
    use HasApiTokens,  HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'google_id',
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
            'role' => Role::class,
        ];
    }
    public function satuanKerja()
    {
        return $this->belongsTo(Satuan_Kerja::class);
    }

    public function pegawaais()
{
    return $this->hasMany(Pegawaai::class,'users_id');
}
    public function getRoleAttribute()
    {
        if ($this->satuankerja) {
            return $this->satuankerja->name === 'Direktorat' ? 'Dekan' : 'Tendik';
        }

        return null;
    }
    public function Surat()
    {
        return $this->hasMany(surat::class);
}


    
}
