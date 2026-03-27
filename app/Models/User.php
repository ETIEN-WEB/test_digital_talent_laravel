<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $keyType = 'string';

    public $incrementing = false;

    public static function booted() {
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    /** UTILISSATEUR
     * Mail: huberson@gmail.com
     * MP: huberson@gmail.com
     */

    public const PHOTO_UPLOAD_PATH = 'images/uploads/user';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'contact',
        'img',
    ];

    public function prepareData(array $input)
    {
        $user['name'] = htmlspecialchars_decode($input['name'] ?? null);
        $user['contact'] = htmlspecialchars_decode($input['contact'] ?? null);
        //$user['last_name'] = htmlspecialchars_decode($input['last_name'] ?? null);
        $user['email'] = htmlspecialchars_decode($input['email'] ?? null);
        //$user['age'] = (isset($input['age']) && !empty($input['age']))  ? htmlspecialchars_decode($input['age']) : null;

        (!empty(htmlspecialchars_decode($input['password'] ?? '')) && htmlspecialchars_decode($input['password'] ?? '') != '' ) ? $user['password'] =  Hash::make(htmlspecialchars_decode($input['password'])) : '';
        return $user;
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
